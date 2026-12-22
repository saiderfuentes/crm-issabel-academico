<?php
// api.php - VERSIÓN COMPLETA CON CIUDAD, EXTENSIÓN DE AGENTE, ELIMINAR Y ACTUALIZAR LLAMADA
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// CONFIGURACIÓN
$config = [
    'host' => getenv('CRM_DB_HOST') ?: '127.0.0.1',
    'dbname' => getenv('CRM_DB_NAME') ?: 'crm_issabel_demo',
    'username' => getenv('CRM_DB_USER'),
    'password' => getenv('CRM_DB_PASSWORD'),
    'charset' => 'utf8mb4'
];

function conectarMySQL() {
    global $config;
    if (!$config['username'] || !$config['password']) {
        return null;
    }
    try {
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Error MySQL: " . $e->getMessage());
        return null;
    }
}

function sanitizar($dato) {
    if ($dato === null || $dato === '') return null;
    return trim($dato);
}

$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {
        case 'crear_paciente':
            crearPaciente();
            break;
        case 'actualizar_paciente':
            actualizarPaciente();
            break;
        case 'buscar_paciente':
            buscarPaciente();
            break;
        case 'obtener_paciente':
            obtenerPaciente();
            break;
        case 'registrar_llamada':
            registrarLlamada();
            break;
        case 'obtener_historial':
            obtenerHistorialLlamadas();
            break;
        case 'reporte_completo':
            reporteCompleto();
            break;
        case 'eliminar_paciente':
            eliminarPaciente();
            break;
        case 'actualizar_llamada':
            actualizarLlamada();
            break;
        case 'test':
            testConexion();
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

// ============================================
// PACIENTES
// ============================================

function crearPaciente() {
    $pdo = conectarMySQL();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error conexión']);
        return;
    }
    
    $camposRequeridos = ['tipo_documento', 'documento_identificacion', 'nombre', 'apellido', 'telefono_principal', 'ciudad'];
    foreach ($camposRequeridos as $campo) {
        if (empty($_POST[$campo])) {
            echo json_encode(['success' => false, 'message' => "Falta: $campo"]);
            return;
        }
    }
    
    try {
        $pdo->beginTransaction();
        
        $documento = sanitizar($_POST['documento_identificacion']);
        
        // SOLO verificar por documento (NO por teléfono)
        $checkSql = "SELECT id FROM pacientes WHERE documento_identificacion = :doc LIMIT 1";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            ':doc' => $documento
        ]);
        
        if ($checkStmt->fetch()) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Ya existe un paciente con este documento de identidad']);
            return;
        }
        
        // INSERT en pacientes (sin verificar teléfono duplicado)
        $sql = "INSERT INTO pacientes (
            tipo_documento, documento_identificacion, nombre, apellido,
            genero, telefono_principal, telefono_adicional, ciudad, fecha_creacion
        ) VALUES (
            :tipo_doc, :doc, :nombre, :apellido,
            :genero, :telefono, :telefono_adicional, :ciudad, NOW()
        )";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':tipo_doc' => strtoupper(sanitizar($_POST['tipo_documento'])),
            ':doc' => $documento,
            ':nombre' => strtoupper(sanitizar($_POST['nombre'])),
            ':apellido' => strtoupper(sanitizar($_POST['apellido'])),
            ':genero' => strtoupper(sanitizar($_POST['genero'] ?? 'O')),
            ':telefono' => sanitizar($_POST['telefono_principal']),
            ':telefono_adicional' => sanitizar($_POST['telefono_adicional'] ?? ''),
            ':ciudad' => strtoupper(sanitizar($_POST['ciudad']))
        ]);
        
        $pacienteId = $pdo->lastInsertId();
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Paciente creado exitosamente',
            'paciente_id' => $pacienteId
        ]);
        
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

function actualizarPaciente() {
    $pdo = conectarMySQL();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión']);
        return;
    }
    
    $pacienteId = $_POST['paciente_id'] ?? $_POST['id'] ?? '';
    
    if (empty($pacienteId)) {
        echo json_encode(['success' => false, 'message' => 'Se requiere ID del paciente']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        // Obtener datos actuales
        $sqlActual = "SELECT * FROM pacientes WHERE id = :id";
        $stmtActual = $pdo->prepare($sqlActual);
        $stmtActual->execute([':id' => $pacienteId]);
        $pacienteActual = $stmtActual->fetch();
        
        if (!$pacienteActual) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
            return;
        }
        
        // Verificar duplicados de documento
        if (!empty($_POST['documento_identificacion']) && $_POST['documento_identificacion'] != $pacienteActual['documento_identificacion']) {
            $checkSql = "SELECT id FROM pacientes WHERE documento_identificacion = :doc AND id != :id LIMIT 1";
            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([
                ':doc' => sanitizar($_POST['documento_identificacion']),
                ':id' => $pacienteId
            ]);
            if ($checkStmt->fetch()) {
                $pdo->rollBack();
                echo json_encode(['success' => false, 'message' => 'Ya existe otro paciente con este documento']);
                return;
            }
        }
        
        // Verificar duplicados de teléfono
        if (!empty($_POST['telefono_principal']) && $_POST['telefono_principal'] != $pacienteActual['telefono_principal']) {
            $checkSqlTel = "SELECT id FROM pacientes WHERE telefono_principal = :tel AND id != :id LIMIT 1";
            $checkStmtTel = $pdo->prepare($checkSqlTel);
            $checkStmtTel->execute([
                ':tel' => sanitizar($_POST['telefono_principal']),
                ':id' => $pacienteId
            ]);
            if ($checkStmtTel->fetch()) {
                $pdo->rollBack();
                echo json_encode(['success' => false, 'message' => 'Ya existe otro paciente con este teléfono']);
                return;
            }
        }
        
        // ACTUALIZAR pacientes (incluyendo ciudad y MAYÚSCULAS)
        $updates = [];
        $params = [':id' => $pacienteId];
        
        if (isset($_POST['tipo_documento'])) {
            $updates[] = "tipo_documento = :tipo_doc";
            $params[':tipo_doc'] = strtoupper(sanitizar($_POST['tipo_documento']));
        }
        if (isset($_POST['documento_identificacion'])) {
            $updates[] = "documento_identificacion = :doc";
            $params[':doc'] = sanitizar($_POST['documento_identificacion']);
        }
        if (isset($_POST['nombre'])) {
            $updates[] = "nombre = :nombre";
            $params[':nombre'] = strtoupper(sanitizar($_POST['nombre']));
        }
        if (isset($_POST['apellido'])) {
            $updates[] = "apellido = :apellido";
            $params[':apellido'] = strtoupper(sanitizar($_POST['apellido']));
        }
        if (isset($_POST['genero'])) {
            $updates[] = "genero = :genero";
            $params[':genero'] = strtoupper(sanitizar($_POST['genero']));
        }
        if (isset($_POST['telefono_principal'])) {
            $updates[] = "telefono_principal = :telefono";
            $params[':telefono'] = sanitizar($_POST['telefono_principal']);
        }
        if (isset($_POST['telefono_adicional'])) {
            $updates[] = "telefono_adicional = :telefono_adicional";
            $params[':telefono_adicional'] = sanitizar($_POST['telefono_adicional']);
        }
        if (isset($_POST['ciudad'])) {
            $updates[] = "ciudad = :ciudad";
            $params[':ciudad'] = strtoupper(sanitizar($_POST['ciudad']));
        }
        
        $updates[] = "fecha_actualizacion = NOW()";
        
        if (!empty($updates)) {
            $sql = "UPDATE pacientes SET " . implode(', ', $updates) . " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
        
        // ACTUALIZAR campañas_registros (usando paciente_id)
        $updatesCamp = [];
        $paramsCamp = [':paciente_id' => $pacienteId];
        
        if (isset($_POST['tipo_documento'])) {
            $updatesCamp[] = "tipo_documento = :tipo_doc";
            $paramsCamp[':tipo_doc'] = strtoupper(sanitizar($_POST['tipo_documento']));
        }
        if (isset($_POST['documento_identificacion'])) {
            $updatesCamp[] = "documento_identificacion = :doc";
            $paramsCamp[':doc'] = sanitizar($_POST['documento_identificacion']);
        }
        if (isset($_POST['nombre'])) {
            $updatesCamp[] = "nombre = :nombre";
            $paramsCamp[':nombre'] = strtoupper(sanitizar($_POST['nombre']));
        }
        if (isset($_POST['apellido'])) {
            $updatesCamp[] = "apellido = :apellido";
            $paramsCamp[':apellido'] = strtoupper(sanitizar($_POST['apellido']));
        }
        if (isset($_POST['genero'])) {
            $updatesCamp[] = "genero = :genero";
            $paramsCamp[':genero'] = strtoupper(sanitizar($_POST['genero']));
        }
        if (isset($_POST['telefono_principal'])) {
            $updatesCamp[] = "telefono = :telefono";
            $paramsCamp[':telefono'] = sanitizar($_POST['telefono_principal']);
        }
        if (isset($_POST['telefono_adicional'])) {
            $updatesCamp[] = "telefono_adicional = :telefono_adicional";
            $paramsCamp[':telefono_adicional'] = sanitizar($_POST['telefono_adicional']);
        }
        
        $updatesCamp[] = "fecha_actualizacion = NOW()";
        
        if (!empty($updatesCamp)) {
            $sqlCamp = "UPDATE campañas_registros SET " . implode(', ', $updatesCamp) . " WHERE paciente_id = :paciente_id";
            $stmtCamp = $pdo->prepare($sqlCamp);
            $stmtCamp->execute($paramsCamp);
        }
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Paciente actualizado correctamente'
        ]);
        
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

function buscarPaciente() {
    $pdo = conectarMySQL();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error conexión']);
        return;
    }
    
    $telefono = $_GET['telefono'] ?? '';
    $documento = $_GET['documento'] ?? '';
    $id = $_GET['id'] ?? '';
    
    try {
        $paciente = null;
        
        if (!empty($id)) {
            $sql = "SELECT * FROM pacientes WHERE id = :id LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $paciente = $stmt->fetch();
        } elseif (!empty($documento)) {
            $sql = "SELECT * FROM pacientes WHERE documento_identificacion = :doc LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':doc' => $documento]);
            $paciente = $stmt->fetch();
            
            if (!$paciente) {
                $sql2 = "SELECT c.*, p.id as paciente_id_real FROM campañas_registros c 
                        LEFT JOIN pacientes p ON c.documento_identificacion = p.documento_identificacion
                        WHERE c.documento_identificacion = :doc LIMIT 1";
                $stmt2 = $pdo->prepare($sql2);
                $stmt2->execute([':doc' => $documento]);
                $paciente = $stmt2->fetch();
                if ($paciente) {
                    $paciente['id'] = $paciente['paciente_id_real'] ?? null;
                    $paciente['telefono_principal'] = $paciente['telefono'];
                }
            }
        } elseif (!empty($telefono)) {
            $sql = "SELECT * FROM pacientes WHERE telefono_principal = :tel OR telefono_adicional = :tel LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':tel' => $telefono]);
            $paciente = $stmt->fetch();
            
            if (!$paciente) {
                $sql2 = "SELECT c.*, p.id as paciente_id_real FROM campañas_registros c 
                        LEFT JOIN pacientes p ON c.documento_identificacion = p.documento_identificacion
                        WHERE c.telefono = :tel OR c.telefono_adicional = :tel LIMIT 1";
                $stmt2 = $pdo->prepare($sql2);
                $stmt2->execute([':tel' => $telefono]);
                $paciente = $stmt2->fetch();
                if ($paciente) {
                    $paciente['id'] = $paciente['paciente_id_real'] ?? null;
                    $paciente['telefono_principal'] = $paciente['telefono'];
                }
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Proporcione ID, teléfono o documento']);
            return;
        }
        
        if ($paciente) {
            // Contar total de registros (llamadas + citas)
            $totalRegistros = 0;
            if (!empty($paciente['id'])) {
                $sqlLlamadas = "SELECT COUNT(*) as total FROM campañas_registros WHERE paciente_id = :id";
                $stmtLlamadas = $pdo->prepare($sqlLlamadas);
                $stmtLlamadas->execute([':id' => $paciente['id']]);
                $llamadas = $stmtLlamadas->fetch();
                
                $sqlCitas = "SELECT COUNT(*) as total FROM historial_citas WHERE paciente_id = :id";
                $stmtCitas = $pdo->prepare($sqlCitas);
                $stmtCitas->execute([':id' => $paciente['id']]);
                $citas = $stmtCitas->fetch();
                
                $totalRegistros = ($llamadas['total'] ?? 0) + ($citas['total'] ?? 0);
            }
            
            echo json_encode([
                'success' => true,
                'paciente' => $paciente,
                'total_registros' => $totalRegistros
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

function obtenerPaciente() {
    $pdo = conectarMySQL();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error conexión']);
        return;
    }
    
    $id = $_GET['id'] ?? $_POST['id'] ?? '';
    
    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Se requiere ID del paciente']);
        return;
    }
    
    try {
        $sql = "SELECT * FROM pacientes WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $paciente = $stmt->fetch();
        
        if ($paciente) {
            echo json_encode([
                'success' => true,
                'paciente' => $paciente
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// ============================================
// ELIMINAR PACIENTE
// ============================================
function eliminarPaciente() {
    $pdo = conectarMySQL();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión']);
        return;
    }
    
    $pacienteId = $_POST['paciente_id'] ?? $_POST['id'] ?? '';
    
    if (empty($pacienteId)) {
        echo json_encode(['success' => false, 'message' => 'Se requiere ID del paciente']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        // Verificar si el paciente existe
        $checkSql = "SELECT id, nombre, apellido FROM pacientes WHERE id = :id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([':id' => $pacienteId]);
        $paciente = $checkStmt->fetch();
        
        if (!$paciente) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
            return;
        }
        
        // 1. Eliminar de historial_citas
        $stmt1 = $pdo->prepare("DELETE FROM historial_citas WHERE paciente_id = ?");
        $stmt1->execute([$pacienteId]);
        $citasEliminadas = $stmt1->rowCount();
        
        // 2. Eliminar de campañas_registros
        $stmt2 = $pdo->prepare("DELETE FROM campañas_registros WHERE paciente_id = ?");
        $stmt2->execute([$pacienteId]);
        $llamadasEliminadas = $stmt2->rowCount();
        
        // 3. Eliminar de pacientes
        $stmt3 = $pdo->prepare("DELETE FROM pacientes WHERE id = ?");
        $stmt3->execute([$pacienteId]);
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => "Paciente {$paciente['nombre']} {$paciente['apellido']} eliminado correctamente",
            'detalles' => [
                'citas_eliminadas' => $citasEliminadas,
                'llamadas_eliminadas' => $llamadasEliminadas
            ]
        ]);
        
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error al eliminar: ' . $e->getMessage()]);
    }
}

// ============================================
// ACTUALIZAR LLAMADA - VERSIÓN CORREGIDA
// ============================================
function actualizarLlamada() {
    $pdo = conectarMySQL();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error de conexión']);
        return;
    }
    
    $registro_id = $_POST['registro_id'] ?? '';
    
    if (empty($registro_id)) {
        echo json_encode(['success' => false, 'message' => 'Se requiere ID del registro']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        // Actualizar campañas_registros - NOMBRES CORRECTOS DE COLUMNAS
        $updates = [];
        $params = [':id' => $registro_id];
        
        // Mapeo de nombres de campos del formulario a nombres de columnas en la BD
        $campos = [
            'fecha_cita' => 'fecha_asignacion_cita',
            'hora_cita' => 'hora_asignacion_cita',
            'especialidad' => 'especialidad',
            'medico' => 'medico',
            'sede' => 'sede',
            'tipificacion' => 'tipificacion',
            'observaciones' => 'observaciones'
        ];
        
        foreach ($campos as $formField => $dbColumn) {
            if (isset($_POST[$formField])) {
                $updates[] = "$dbColumn = :$formField";
                $params[":$formField"] = sanitizar($_POST[$formField]);
            }
        }
        
        $updates[] = "fecha_actualizacion = NOW()";
        
        if (!empty($updates)) {
            $sql = "UPDATE campañas_registros SET " . implode(', ', $updates) . " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
        
        // Si hay cita asociada, actualizar también historial_citas
        if (!empty($_POST['fecha_cita']) || !empty($_POST['especialidad'])) {
            // Buscar si existe cita asociada
            $sqlBuscar = "SELECT id FROM historial_citas WHERE registro_llamada_id = :reg_id";
            $stmtBuscar = $pdo->prepare($sqlBuscar);
            $stmtBuscar->execute([':reg_id' => $registro_id]);
            $cita = $stmtBuscar->fetch();
            
            if ($cita) {
                // Actualizar cita existente
                $updatesCita = [];
                $paramsCita = [':id' => $cita['id']];
                
                if (isset($_POST['fecha_cita'])) {
                    $updatesCita[] = "fecha_asignacion_cita = :fecha";
                    $paramsCita[':fecha'] = sanitizar($_POST['fecha_cita']);
                }
                if (isset($_POST['hora_cita'])) {
                    $updatesCita[] = "hora_asignacion_cita = :hora";
                    $paramsCita[':hora'] = sanitizar($_POST['hora_cita']);
                }
                if (isset($_POST['especialidad'])) {
                    $updatesCita[] = "especialidad = :especialidad";
                    $paramsCita[':especialidad'] = sanitizar($_POST['especialidad']);
                }
                if (isset($_POST['medico'])) {
                    $updatesCita[] = "medico = :medico";
                    $paramsCita[':medico'] = sanitizar($_POST['medico']);
                }
                if (isset($_POST['sede'])) {
                    $updatesCita[] = "sede = :sede";
                    $paramsCita[':sede'] = sanitizar($_POST['sede']);
                }
                if (isset($_POST['observaciones'])) {
                    $updatesCita[] = "observaciones = :observaciones";
                    $paramsCita[':observaciones'] = sanitizar($_POST['observaciones']);
                }
                
                if (!empty($updatesCita)) {
                    $sqlCita = "UPDATE historial_citas SET " . implode(', ', $updatesCita) . " WHERE id = :id";
                    $stmtCita = $pdo->prepare($sqlCita);
                    $stmtCita->execute($paramsCita);
                }
            }
        }
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Registro actualizado correctamente'
        ]);
        
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// ============================================
// REGISTRO DE LLAMADAS Y CITAS
// ============================================

function registrarLlamada() {
    $pdo = conectarMySQL();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error conexión']);
        return;
    }
    
    $camposRequeridos = ['paciente_id', 'tipificacion'];
    foreach ($camposRequeridos as $campo) {
        if (empty($_POST[$campo])) {
            echo json_encode(['success' => false, 'message' => "Falta: $campo"]);
            return;
        }
    }
    
    $paciente_id = sanitizar($_POST['paciente_id']);
    $tipificacion = sanitizar($_POST['tipificacion']);
    $agente = sanitizar($_POST['agente'] ?? 'SISTEMA');
    $llamada_id = sanitizar($_POST['llamada_id'] ?? '');
    
    // Verificación de duplicados
    if (!empty($llamada_id)) {
        $checkSql = "SELECT id FROM campañas_registros WHERE llamada_id = :llamada_id AND paciente_id = :paciente_id LIMIT 1";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            ':llamada_id' => $llamada_id,
            ':paciente_id' => $paciente_id
        ]);
        if ($checkStmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Esta llamada ya fue registrada anteriormente']);
            return;
        }
    }
    
    try {
        $pdo->beginTransaction();
        
        // Verificar paciente
        $sqlPac = "SELECT id, documento_identificacion, nombre, apellido, tipo_documento, telefono_principal, ciudad 
                   FROM pacientes WHERE id = :id";
        $stmtPac = $pdo->prepare($sqlPac);
        $stmtPac->execute([':id' => $paciente_id]);
        $paciente = $stmtPac->fetch();
        
        if (!$paciente) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
            return;
        }
        
        // Preparar observaciones
        $observaciones = $_POST['observaciones'] ?? '';
        $detalles = "Tipificación: $tipificacion. Agente: $agente. ";
        
        // Si hay datos de cita, agregarlos a observaciones
        if (!empty($_POST['fecha_cita']) || !empty($_POST['especialidad']) || !empty($_POST['medico'])) {
            $detalles .= "Datos de cita: ";
            if (!empty($_POST['fecha_cita'])) $detalles .= "Fecha: {$_POST['fecha_cita']} ";
            if (!empty($_POST['hora_cita'])) $detalles .= "Hora: {$_POST['hora_cita']} ";
            if (!empty($_POST['especialidad'])) $detalles .= "Especialidad: {$_POST['especialidad']} ";
            if (!empty($_POST['medico'])) $detalles .= "Médico: {$_POST['medico']} ";
            if (!empty($_POST['sede'])) $detalles .= "Sede: {$_POST['sede']} ";
        }
        
        $observaciones_completas = $detalles . ($observaciones ? " | Observaciones: $observaciones" : "");
        
        // Registrar en campañas_registros
        $sqlReg = "INSERT INTO campañas_registros (
            paciente_id, tipo_documento, documento_identificacion, nombre, apellido,
            telefono, observaciones, agente, llamada_id, tipificacion,
            fecha_creacion, fecha_actualizacion
        ) VALUES (
            :paciente_id, :tipo_doc, :doc, :nombre, :apellido,
            :telefono, :observaciones, :agente, :llamada_id, :tipificacion,
            NOW(), NOW()
        )";
        
        $stmtReg = $pdo->prepare($sqlReg);
        $stmtReg->execute([
            ':paciente_id' => $paciente_id,
            ':tipo_doc' => $paciente['tipo_documento'],
            ':doc' => $paciente['documento_identificacion'],
            ':nombre' => $paciente['nombre'],
            ':apellido' => $paciente['apellido'],
            ':telefono' => $paciente['telefono_principal'],
            ':observaciones' => $observaciones_completas,
            ':agente' => $agente,
            ':llamada_id' => $llamada_id,
            ':tipificacion' => $tipificacion
        ]);
        
        $registroId = $pdo->lastInsertId();
        $citaId = null;
        
        // SOLO crear cita si la tipificación es SOLICITUD ASIGNACION DE CITA
        if ($tipificacion === 'SOLICITUD ASIGNACION DE CITA') {
            // Validar campos requeridos para cita
            $camposCita = ['fecha_cita', 'hora_cita', 'especialidad', 'medico', 'sede'];
            foreach ($camposCita as $campo) {
                if (empty($_POST[$campo])) {
                    $pdo->rollBack();
                    echo json_encode(['success' => false, 'message' => "Para asignar cita requiere: $campo"]);
                    return;
                }
            }
            
            // INSERT en historial_citas
            $sqlCita = "INSERT INTO historial_citas (
                paciente_id, fecha_asignacion_cita, hora_asignacion_cita,
                especialidad, medico, sede, observaciones, agente,
                llamada_id, fecha_creacion, registro_llamada_id
            ) VALUES (
                :paciente_id, :fecha_cita, :hora_cita,
                :especialidad, :medico, :sede, :observaciones, :agente,
                :llamada_id, NOW(), :registro_id
            )";
            
            $stmtCita = $pdo->prepare($sqlCita);
            $stmtCita->execute([
                ':paciente_id' => $paciente_id,
                ':fecha_cita' => sanitizar($_POST['fecha_cita']),
                ':hora_cita' => sanitizar($_POST['hora_cita']),
                ':especialidad' => sanitizar($_POST['especialidad']),
                ':medico' => sanitizar($_POST['medico']),
                ':sede' => sanitizar($_POST['sede']),
                ':observaciones' => $observaciones,
                ':agente' => $agente,
                ':llamada_id' => $llamada_id,
                ':registro_id' => $registroId
            ]);
            
            $citaId = $pdo->lastInsertId();
            
            // Actualizar campañas_registros con los datos de la cita
            $updateCamp = "UPDATE campañas_registros SET 
                fecha_asignacion_cita = :fecha_cita,
                hora_asignacion_cita = :hora_cita,
                especialidad = :especialidad,
                medico = :medico,
                sede = :sede,
                cita_id = :cita_id,
                fecha_actualizacion = NOW()
                WHERE id = :registro_id";
            
            $stmtUpdate = $pdo->prepare($updateCamp);
            $stmtUpdate->execute([
                ':fecha_cita' => sanitizar($_POST['fecha_cita']),
                ':hora_cita' => sanitizar($_POST['hora_cita']),
                ':especialidad' => sanitizar($_POST['especialidad']),
                ':medico' => sanitizar($_POST['medico']),
                ':sede' => sanitizar($_POST['sede']),
                ':cita_id' => $citaId,
                ':registro_id' => $registroId
            ]);
        }
        
        $pdo->commit();
        
        $mensaje = $citaId ? 
            'Cita asignada y llamada registrada exitosamente' : 
            'Llamada registrada exitosamente';
        
        echo json_encode([
            'success' => true,
            'message' => $mensaje,
            'registro_id' => $registroId,
            'cita_id' => $citaId,
            'tipificacion' => $tipificacion
        ]);
        
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// ============================================
// HISTORIAL
// ============================================

function obtenerHistorialLlamadas() {
    $pdo = conectarMySQL();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error conexión']);
        return;
    }
    
    $paciente_id = $_GET['paciente_id'] ?? $_POST['paciente_id'] ?? '';
    
    if (empty($paciente_id)) {
        echo json_encode(['success' => false, 'message' => 'Se requiere paciente_id']);
        return;
    }
    
    try {
        // Información del paciente (incluyendo ciudad)
        $sqlInfo = "SELECT id, nombre, apellido, documento_identificacion, telefono_principal, ciudad 
                   FROM pacientes WHERE id = :id";
        $stmtInfo = $pdo->prepare($sqlInfo);
        $stmtInfo->execute([':id' => $paciente_id]);
        $infoPaciente = $stmtInfo->fetch();
        
        if (!$infoPaciente) {
            echo json_encode(['success' => false, 'message' => 'Paciente no encontrado']);
            return;
        }
        
        // Obtener historial de campañas_registros (llamadas)
        $sqlLlamadas = "SELECT 
                id,
                tipificacion,
                observaciones,
                fecha_asignacion_cita,
                hora_asignacion_cita,
                especialidad,
                medico,
                sede,
                cita_id,
                fecha_creacion,
                agente,
                llamada_id
            FROM campañas_registros 
            WHERE paciente_id = :paciente_id 
            ORDER BY fecha_creacion DESC";
        
        $stmtLlamadas = $pdo->prepare($sqlLlamadas);
        $stmtLlamadas->execute([':paciente_id' => $paciente_id]);
        $llamadas = $stmtLlamadas->fetchAll();
        
        // Obtener citas asignadas
        $sqlCitas = "SELECT 
                id,
                fecha_asignacion_cita as fecha_cita,
                hora_asignacion_cita as hora_cita,
                especialidad,
                medico,
                sede,
                observaciones,
                fecha_creacion,
                registro_llamada_id
            FROM historial_citas 
            WHERE paciente_id = :paciente_id 
            ORDER BY fecha_asignacion_cita DESC, hora_asignacion_cita DESC";
        
        $stmtCitas = $pdo->prepare($sqlCitas);
        $stmtCitas->execute([':paciente_id' => $paciente_id]);
        $citas = $stmtCitas->fetchAll();
        
        // Combinar y formatear resultados
        $historial = [];
        
        // Agregar citas
        foreach ($citas as $cita) {
            $item = [
                'tipo' => 'CITA ASIGNADA',
                'fecha' => $cita['fecha_creacion'],
                'tipificacion' => 'SOLICITUD ASIGNACION DE CITA',
                'detalle' => "Cita: {$cita['fecha_cita']} {$cita['hora_cita']} - {$cita['especialidad']} - Dr. {$cita['medico']} - {$cita['sede']}",
                'observaciones' => $cita['observaciones'] ?? '',
                'datos_cita' => [
                    'fecha' => $cita['fecha_cita'],
                    'hora' => $cita['hora_cita'],
                    'especialidad' => $cita['especialidad'],
                    'medico' => $cita['medico'],
                    'sede' => $cita['sede']
                ]
            ];
            
            if ($cita['fecha_cita']) {
                $item['fecha_formateada'] = date('d/m/Y', strtotime($cita['fecha_cita']));
            }
            if ($cita['hora_cita']) {
                $item['hora_formateada'] = date('H:i', strtotime($cita['hora_cita']));
            }
            
            $historial[] = $item;
        }
        
        // Agregar otras llamadas (que no generaron cita)
        foreach ($llamadas as $llamada) {
            if (!$llamada['cita_id']) { // Solo si no generó cita
                $item = [
                    'tipo' => 'REGISTRO DE LLAMADA',
                    'fecha' => $llamada['fecha_creacion'],
                    'tipificacion' => $llamada['tipificacion'] ?? 'SIN TIPIFICAR',
                    'detalle' => '',
                    'observaciones' => $llamada['observaciones'] ?? ''
                ];
                
                if ($llamada['fecha_asignacion_cita']) {
                    $item['detalle'] = "Datos consultados: {$llamada['fecha_asignacion_cita']} {$llamada['hora_asignacion_cita']} - {$llamada['especialidad']} - {$llamada['medico']}";
                }
                
                $historial[] = $item;
            }
        }
        
        // Ordenar por fecha descendente
        usort($historial, function($a, $b) {
            return strtotime($b['fecha']) - strtotime($a['fecha']);
        });
        
        echo json_encode([
            'success' => true,
            'paciente' => $infoPaciente,
            'historial' => $historial,
            'total' => count($historial)
        ]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// ============================================
// REPORTE COMPLETO DE PACIENTES
// ============================================

function reporteCompleto() {
    $pdo = conectarMySQL();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => 'Error conexión']);
        return;
    }
    
    try {
        // Consulta combinada de pacientes, llamadas y citas
        $sql = "SELECT 
            p.id,
            p.nombre,
            p.apellido,
            p.tipo_documento,
            p.documento_identificacion,
            p.telefono_principal as telefono,
            p.ciudad,
            cr.fecha_creacion as fecha_registro,
            cr.agente,
            cr.tipificacion,
            cr.fecha_asignacion_cita as fecha_cita,
            cr.hora_asignacion_cita as hora_cita,
            cr.especialidad,
            cr.medico,
            cr.sede,
            cr.id as registro_id,
            cr.observaciones,
            cr.cita_id as cita_id
        FROM pacientes p
        LEFT JOIN campañas_registros cr ON p.id = cr.paciente_id
        WHERE 1=1";
        
        $params = [];
        
        // Aplicar filtros si existen
        if (!empty($_GET['nombre'])) {
            $sql .= " AND (p.nombre LIKE :nombre OR p.apellido LIKE :nombre)";
            $params[':nombre'] = "%{$_GET['nombre']}%";
        }
        
        if (!empty($_GET['tipo_doc'])) {
            $sql .= " AND p.tipo_documento = :tipo_doc";
            $params[':tipo_doc'] = $_GET['tipo_doc'];
        }
        
        if (!empty($_GET['documento'])) {
            $sql .= " AND p.documento_identificacion LIKE :doc";
            $params[':doc'] = "%{$_GET['documento']}%";
        }
        
        if (!empty($_GET['telefono'])) {
            $sql .= " AND p.telefono_principal LIKE :tel";
            $params[':tel'] = "%{$_GET['telefono']}%";
        }
        
        if (!empty($_GET['ciudad'])) {
            $sql .= " AND p.ciudad = :ciudad";
            $params[':ciudad'] = $_GET['ciudad'];
        }
        
        if (!empty($_GET['fecha_cita_desde'])) {
            $sql .= " AND cr.fecha_asignacion_cita >= :fecha_cita_desde";
            $params[':fecha_cita_desde'] = $_GET['fecha_cita_desde'];
        }
        
        if (!empty($_GET['fecha_cita_hasta'])) {
            $sql .= " AND cr.fecha_asignacion_cita <= :fecha_cita_hasta";
            $params[':fecha_cita_hasta'] = $_GET['fecha_cita_hasta'];
        }
        
        if (!empty($_GET['hora_cita'])) {
            $sql .= " AND cr.hora_asignacion_cita = :hora_cita";
            $params[':hora_cita'] = $_GET['hora_cita'];
        }
        
        if (!empty($_GET['especialidad'])) {
            $sql .= " AND cr.especialidad = :especialidad";
            $params[':especialidad'] = $_GET['especialidad'];
        }
        
        if (!empty($_GET['medico'])) {
            $sql .= " AND cr.medico LIKE :medico";
            $params[':medico'] = "%{$_GET['medico']}%";
        }
        
        if (!empty($_GET['sede'])) {
            $sql .= " AND cr.sede LIKE :sede";
            $params[':sede'] = "%{$_GET['sede']}%";
        }
        
        if (!empty($_GET['fecha_reg_desde'])) {
            $sql .= " AND DATE(cr.fecha_creacion) >= :fecha_reg_desde";
            $params[':fecha_reg_desde'] = $_GET['fecha_reg_desde'];
        }
        
        if (!empty($_GET['fecha_reg_hasta'])) {
            $sql .= " AND DATE(cr.fecha_creacion) <= :fecha_reg_hasta";
            $params[':fecha_reg_hasta'] = $_GET['fecha_reg_hasta'];
        }
        
        if (!empty($_GET['agente'])) {
            $sql .= " AND cr.agente LIKE :agente";
            $params[':agente'] = "%{$_GET['agente']}%";
        }
        
        if (!empty($_GET['tipificacion'])) {
            $sql .= " AND cr.tipificacion = :tipificacion";
            $params[':tipificacion'] = $_GET['tipificacion'];
        }
        
        if (!empty($_GET['solo_con_actividad']) && $_GET['solo_con_actividad'] == '1') {
            $sql .= " AND cr.fecha_creacion IS NOT NULL";
        }
        
        $sql .= " ORDER BY cr.fecha_creacion DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultados = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'datos' => $resultados,
            'total' => count($resultados)
        ]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// ============================================
// TEST
// ============================================

function testConexion() {
    $pdo = conectarMySQL();
    if ($pdo) {
        try {
            $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
            $counts = [];
            foreach ($tables as $table) {
                $result = $pdo->query("SELECT COUNT(*) as total FROM `$table`")->fetch();
                $counts[$table] = $result['total'];
            }
            echo json_encode([
                'success' => true,
                'message' => 'Conexión exitosa',
                'tablas' => $tables,
                'conteos' => $counts,
                'timestamp' => date('Y-m-d H:i:s')
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No se pudo conectar']);
    }
}
?>