<?php
// ============================================
// VERIFICACIÓN DE SESIÓN
// ============================================
require_once 'config.php';

if (!verificarSesion()) {
    header('Location: login.php');
    exit();
}

$usuario = getUsuarioActual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Pacientes - CRM Issabel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            padding: 20px;
        }
        .container { max-width: 1400px; margin: 0 auto; }
        
        .header {
            background: linear-gradient(135deg, #1e2b4f 0%, #2c3e50 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header h1 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255,255,255,0.1);
            padding: 10px 20px;
            border-radius: 50px;
        }
        
        .user-info i {
            color: #ffd700;
            font-size: 18px;
        }
        
        .user-info span {
            font-weight: 600;
        }
        
        .user-info .rol {
            font-size: 12px;
            opacity: 0.8;
            background: rgba(255,255,255,0.2);
            padding: 3px 10px;
            border-radius: 20px;
        }
        
        .btn-logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .btn-logout:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220,53,69,0.3);
        }
        
        .btn-volver {
            background: white;
            color: #1e2b4f;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .btn-volver:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,255,255,0.3);
        }
        
        .filtros-panel {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .filtros-titulo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            cursor: pointer;
        }
        
        .filtros-titulo h3 {
            color: #1e2b4f;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .filtros-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .filtro-group {
            display: flex;
            flex-direction: column;
        }
        
        .filtro-group label {
            font-size: 12px;
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .filtro-group input, .filtro-group select {
            padding: 10px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .filtro-group input:focus, .filtro-group select:focus {
            border-color: #667eea;
            outline: none;
        }
        
        .filtros-acciones {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
        }
        
        .btn-outline {
            background: white;
            border: 2px solid #667eea;
            color: #667eea;
        }
        
        .btn-outline:hover {
            background: #667eea;
            color: white;
        }
        
        .btn-outline-success {
            background: white;
            border: 2px solid #28a745;
            color: #28a745;
        }
        
        .btn-outline-success:hover {
            background: #28a745;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .resumen-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            text-align: center;
        }
        
        .stat-card .label {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 5px;
        }
        
        .stat-card .value {
            font-size: 24px;
            font-weight: 700;
            color: #1e2b4f;
        }
        
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        th {
            background: #1e2b4f;
            color: white;
            padding: 12px 8px;
            font-weight: 600;
            white-space: nowrap;
        }
        
        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e9ecef;
            white-space: nowrap;
        }
        
        tr:hover {
            background: #f8fafc;
        }
        
        .badge-ciudad {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .badge-ciudadUno {
            background: #e3f2fd;
            color: #0d47a1;
            border: 1px solid #90caf9;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .badge-ciudadDos {
            background: #fff3e0;
            color: #bf360c;
            border: 1px solid #ffb74d;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .badge-ciudad i {
            font-size: 10px;
            margin-right: 3px;
        }
        
        .badge-tipificacion {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            background: #e8f5e9;
            color: #388e3c;
        }
        
        .badge-creacion {
            background: #fff3e0;
            color: #e65100;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }
        
        .acciones-cell {
            display: flex;
            gap: 3px;
            justify-content: center;
        }
        
        .btn-accion {
            padding: 4px 8px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            transition: all 0.2s;
        }
        
        .btn-editar {
            background: #ffc107;
            color: #1e2b4f;
        }
        
        .btn-editar:hover {
            background: #e0a800;
        }
        
        .btn-eliminar {
            background: #dc3545;
            color: white;
        }
        
        .btn-eliminar:hover {
            background: #c82333;
        }
        
        .btn-ver {
            background: #17a2b8;
            color: white;
        }
        
        .btn-ver:hover {
            background: #138496;
        }
        
        .loading {
            text-align: center;
            padding: 40px;
        }
        
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-size: 16px;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
            font-size: 12px;
        }
        
        .filtro-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 24px;
        }
        
        .filtro-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .filtro-checkbox label {
            margin-bottom: 0;
            cursor: pointer;
        }
        
        .paginacion-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 10px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .paginacion-pages {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        
        .page-btn {
            min-width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            background: white;
            color: #1e2b4f;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .page-btn:hover:not(.active):not(:disabled) {
            border-color: #667eea;
            color: #667eea;
        }
        
        .page-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
        }
        
        .page-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .rango-info {
            color: #6c757d;
            font-size: 14px;
        }
        
        .tabs-container {
            margin-bottom: 20px;
            overflow-x: auto;
            white-space: nowrap;
            padding: 5px 0;
            -webkit-overflow-scrolling: touch;
        }
        
        .tabs {
            display: inline-flex;
            gap: 5px;
            background: white;
            padding: 5px;
            border-radius: 50px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tab {
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 600;
            color: #6c757d;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 13px;
        }
        
        .tab:hover {
            background: #f8f9fa;
            color: #667eea;
        }
        
        .tab.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(102,126,234,0.3);
        }
        
        .filtros-activos {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
            padding: 10px;
            background: #e8f4fd;
            border-radius: 8px;
            align-items: center;
        }
        
        .filtro-etiqueta {
            background: #667eea;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .filtro-etiqueta i {
            cursor: pointer;
        }
        
        .filtro-etiqueta i:hover {
            color: #ffd700;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            max-width: 700px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }
        
        .modal-header h3 {
            color: #1e2b4f;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #6c757d;
        }
        
        .modal-close:hover {
            color: #dc3545;
        }
        
        .modal-body {
            margin-bottom: 20px;
        }
        
        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            padding-top: 20px;
            border-top: 2px solid #f1f5f9;
        }
        
        .toast-container {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 400px;
        }
        
        .toast {
            padding: 18px 25px;
            border-radius: 16px;
            color: white;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            animation: slideInRight 0.3s ease, fadeOut 0.3s ease 4.7s forwards;
            border-left: 6px solid rgba(255,255,255,0.3);
        }
        
        @keyframes slideInRight {
            from { transform: translateX(100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(100px); }
        }
        
        .toast-success { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
        .toast-error { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); }
        .toast-info { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); }
        .toast-warning { background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); color: #212529; }
        
        .toast-close {
            margin-left: auto;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
        }
        
        .toast-close:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .info-orden {
            background: #cce5ff;
            border: 1px solid #b8daff;
            color: #004085;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .filtros-grid {
                grid-template-columns: 1fr;
            }
            
            .filtros-acciones {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .acciones-cell {
                flex-direction: column;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .user-info {
                width: 100%;
                justify-content: space-between;
            }
            
            .paginacion-info {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .paginacion-pages {
                justify-content: center;
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- Modal de Edición de Paciente -->
    <div id="modalEdicion" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> EDITAR PACIENTE</h3>
                <button class="modal-close" onclick="cerrarModal()">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_id">
                
                <div class="filtro-group" style="margin-bottom: 15px;">
                    <label><i class="fas fa-id-card"></i> TIPO DOCUMENTO</label>
                    <select id="edit_tipo_documento">
                        <option value="CC">CC</option>
                        <option value="TI">TI</option>
                        <option value="RC">RC</option>
                        <option value="CE">CE</option>
                        <option value="PASAPORTE">PASAPORTE</option>
                        <option value="OTRO">OTRO</option>
                    </select>
                </div>
                
                <div class="filtro-group" style="margin-bottom: 15px;">
                    <label><i class="fas fa-hashtag"></i> NÚMERO DOCUMENTO</label>
                    <input type="text" id="edit_documento" placeholder="Número de documento">
                </div>
                
                <div class="filtro-group" style="margin-bottom: 15px;">
                    <label><i class="fas fa-user"></i> NOMBRE</label>
                    <input type="text" id="edit_nombre" placeholder="Nombre" 
                           onkeyup="this.value = this.value.toUpperCase()" 
                           style="text-transform: uppercase;">
                </div>
                
                <div class="filtro-group" style="margin-bottom: 15px;">
                    <label><i class="fas fa-user-friends"></i> APELLIDO</label>
                    <input type="text" id="edit_apellido" placeholder="Apellido" 
                           onkeyup="this.value = this.value.toUpperCase()" 
                           style="text-transform: uppercase;">
                </div>
                
                <div class="filtro-group" style="margin-bottom: 15px;">
                    <label><i class="fas fa-phone"></i> TELÉFONO</label>
                    <input type="text" id="edit_telefono" placeholder="Teléfono">
                </div>
                
                <div class="filtro-group" style="margin-bottom: 15px;">
                    <label><i class="fas fa-city"></i> CIUDAD</label>
                    <select id="edit_ciudad">
    <option value="">Seleccionar</option>
    <option value="CIUDAD DE PRUEBA 1">Ciudad de prueba 1</option>
    <option value="CIUDAD DE PRUEBA 2">Ciudad de prueba 2</option>
</select>
                </div>
            </div>
            <div class="modal-footer">
                <button onclick="guardarEdicion()" class="btn btn-success">
                    <i class="fas fa-save"></i> GUARDAR
                </button>
                <button onclick="cerrarModal()" class="btn btn-secondary">
                    <i class="fas fa-times"></i> CANCELAR
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de Edición de Llamada -->
    <div id="modalEdicionLlamada" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> EDITAR REGISTRO DE LLAMADA</h3>
                <button class="modal-close" onclick="cerrarModalLlamada()">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_llamada_id">
                
                <div class="filtros-grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="filtro-group">
                        <label><i class="fas fa-calendar-day"></i> FECHA CITA</label>
                        <input type="date" id="edit_fecha_cita">
                    </div>
                    <div class="filtro-group">
                        <label><i class="fas fa-clock"></i> HORA CITA</label>
                        <input type="time" id="edit_hora_cita">
                    </div>
                </div>
                
                <div class="filtros-grid" style="grid-template-columns: 1fr 1fr; margin-top: 15px;">
                    <div class="filtro-group">
                        <label><i class="fas fa-tag"></i> TIPIFICACIÓN</label>
                        <select id="edit_tipificacion">
                            <option value="">SELECCIONE</option>
                            <option value="SOLICITUD ASIGNACION DE CITA">SOLICITUD ASIGNACION DE CITA</option>
                            <option value="INFORMACION GENERAL">INFORMACION GENERAL</option>
                            <option value="FALTA DISPONIBILIDAD AGENDA">FALTA DISPONIBILIDAD AGENDA</option>
                            <option value="CANCELACION DE CITA">CANCELACION DE CITA</option>
                            <option value="LLAMADA CAIDA">LLAMADA CAIDA</option>
                            <option value="INFORMACION CITA PROGRAMADA">INFORMACION CITA PROGRAMADA</option>
                            <option value="FALLO DEL SISTEMA">FALLO DEL SISTEMA</option>
                            <option value="LLAMADA ABANDONADA">LLAMADA ABANDONADA</option>
                        </select>
                    </div>
                    <div class="filtro-group">
                        <label><i class="fas fa-stethoscope"></i> ESPECIALIDAD</label>
                        <select id="edit_especialidad">
    <option value="">SELECCIONE</option>
    <option value="Consulta general de prueba">Consulta general de prueba</option>
</select>
                    </div>
                </div>
                
                <div class="filtros-grid" style="grid-template-columns: 1fr 1fr; margin-top: 15px;">
                    <div class="filtro-group">
                        <label><i class="fas fa-user-md"></i> MÉDICO</label>
                        <select id="edit_medico" class="w-100">
    <option value="">SELECCIONE MÉDICO</option>
    <option value="Profesional de prueba">Profesional de prueba</option>
</select>
                    </div>
                    <div class="filtro-group">
                        <label><i class="fas fa-building"></i> SEDE</label>
                        <select id="edit_sede">
    <option value="">SELECCIONE</option>
    <option value="SEDE DE PRUEBA 1">Sede de prueba 1</option>
    <option value="SEDE DE PRUEBA 2">Sede de prueba 2</option>
</select>
                    </div>
                </div>
                
                <div class="filtro-group" style="margin-top: 15px;">
                    <label><i class="fas fa-comment-medical"></i> OBSERVACIONES</label>
                    <textarea id="edit_observaciones" rows="3" placeholder="Observaciones..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button onclick="guardarEdicionLlamada()" class="btn btn-success">
                    <i class="fas fa-save"></i> GUARDAR
                </button>
                <button onclick="cerrarModalLlamada()" class="btn btn-secondary">
                    <i class="fas fa-times"></i> CANCELAR
                </button>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Header con información de usuario -->
        <div class="header">
            <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                <h1>
                    <i class="fas fa-file-alt"></i>
                    Reporte de Pacientes y Citas
                </h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($usuario['nombre']); ?></span>
                    <span class="rol"><?php echo htmlspecialchars($usuario['rol']); ?></span>
                </div>
            </div>
            <div style="display: flex; gap: 10px;">
                <button onclick="window.location.href='index.html'" class="btn-volver">
                    <i class="fas fa-arrow-left"></i> CRM
                </button>
                <button onclick="window.location.href='logout.php'" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> SALIR
                </button>
            </div>
        </div>
        
        <!-- Panel de Filtros -->
        <div class="filtros-panel">
            <div class="filtros-titulo" onclick="toggleFiltros()">
                <h3>
                    <i class="fas fa-filter"></i>
                    Filtros de Búsqueda
                </h3>
                <i class="fas fa-chevron-down" id="toggleIcon"></i>
            </div>
            
            <div id="filtrosContent">
                <div class="filtros-grid">
                    <div class="filtro-group">
                        <label><i class="fas fa-user"></i> PACIENTE</label>
                        <input type="text" id="filtroNombre" placeholder="Nombre o apellido" 
                               onkeyup="this.value = this.value.toUpperCase()" 
                               style="text-transform: uppercase;">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-id-card"></i> TIPO DOCUMENTO</label>
                        <select id="filtroTipoDoc">
                            <option value="">TODOS</option>
                            <option value="CC">CC</option>
                            <option value="TI">TI</option>
                            <option value="RC">RC</option>
                            <option value="CE">CE</option>
                            <option value="PASAPORTE">PASAPORTE</option>
                            <option value="OTRO">OTRO</option>
                        </select>
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-hashtag"></i> NÚMERO DOCUMENTO</label>
                        <input type="text" id="filtroDocumento" placeholder="Número documento">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-phone"></i> TELÉFONO</label>
                        <input type="text" id="filtroTelefono" placeholder="Teléfono">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-city"></i> CIUDAD</label>
                        <select id="filtroCiudad">
    <option value="">TODAS</option>
    <option value="CIUDAD DE PRUEBA 1">Ciudad de prueba 1</option>
    <option value="CIUDAD DE PRUEBA 2">Ciudad de prueba 2</option>
</select>
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-calendar"></i> FECHA CITA DESDE</label>
                        <input type="date" id="filtroFechaCitaDesde">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-calendar"></i> FECHA CITA HASTA</label>
                        <input type="date" id="filtroFechaCitaHasta">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-clock"></i> HORA CITA</label>
                        <input type="time" id="filtroHoraCita">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-stethoscope"></i> ESPECIALIDAD</label>
                        <select id="filtroEspecialidad">
    <option value="">TODAS</option>
    <option value="Consulta general de prueba">Consulta general de prueba</option>
</select>
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-user-md"></i> MÉDICO</label>
                        <input type="text" id="filtroMedico" placeholder="Nombre médico"
                               onkeyup="this.value = this.value.toUpperCase()" 
                               style="text-transform: uppercase;">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-building"></i> SEDE</label>
                        <select id="filtroSede">
    <option value="">TODAS</option>
    <option value="SEDE DE PRUEBA 1">Sede de prueba 1</option>
    <option value="SEDE DE PRUEBA 2">Sede de prueba 2</option>
</select>
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-calendar-alt"></i> FECHA REGISTRO DESDE</label>
                        <input type="date" id="filtroFechaRegDesde">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-calendar-alt"></i> FECHA REGISTRO HASTA</label>
                        <input type="date" id="filtroFechaRegHasta">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-phone-alt"></i> EXTENSIÓN AGENTE</label>
                        <input type="text" id="filtroAgente" placeholder="Ej: 1005">
                    </div>
                    
                    <div class="filtro-group">
                        <label><i class="fas fa-tag"></i> TIPIFICACIÓN</label>
                        <select id="filtroTipificacion">
                            <option value="">TODAS</option>
                            <option value="SOLICITUD ASIGNACION DE CITA">SOLICITUD ASIGNACION DE CITA</option>
                            <option value="INFORMACION GENERAL">INFORMACION GENERAL</option>
                            <option value="FALTA DISPONIBILIDAD AGENDA">FALTA DISPONIBILIDAD AGENDA</option>
                            <option value="CANCELACION DE CITA">CANCELACION DE CITA</option>
                            <option value="LLAMADA CAIDA">LLAMADA CAIDA</option>
                            <option value="INFORMACION CITA PROGRAMADA">INFORMACION CITA PROGRAMADA</option>
                            <option value="FALLO DEL SISTEMA">FALLO DEL SISTEMA</option>
                            <option value="LLAMADA ABANDONADA">LLAMADA ABANDONADA</option>
                        </select>
                    </div>
                    
                    <div class="filtro-group filtro-checkbox">
                        <input type="checkbox" id="ocultarSinActividad">
                        <label for="ocultarSinActividad">
                            <i class="fas fa-eye-slash"></i> Ocultar pacientes sin actividad
                        </label>
                    </div>
                </div>
                
                <div class="filtros-acciones">
                    <button onclick="aplicarFiltros()" class="btn btn-primary">
                        <i class="fas fa-search"></i> Aplicar Filtros
                    </button>
                    <button onclick="limpiarFiltros()" class="btn btn-secondary">
                        <i class="fas fa-broom"></i> Limpiar
                    </button>
                    <button onclick="exportarExcel()" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Excel
                    </button>
                    <button onclick="exportarPDF()" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> PDF
                    </button>
                    <button onclick="verTodosRegistros()" class="btn btn-info">
                        <i class="fas fa-database"></i> Ver Todos
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Información de ordenamiento -->
        <div class="info-orden">
            <i class="fas fa-sort-amount-down"></i>
            Mostrando registros más recientes primero <strong id="totalRegistrosInfo"></strong>
        </div>
        
        <!-- Pestañas de páginas -->
        <div class="tabs-container" id="tabsContainer" style="display: none;">
            <div class="tabs" id="pageTabs"></div>
        </div>
        
        <!-- Estadísticas Rápidas -->
        <div class="resumen-stats" id="statsContainer">
            <div class="stat-card">
                <div class="label">Total Registros</div>
                <div class="value" id="totalRegistros">0</div>
            </div>
            <div class="stat-card">
                <div class="label">CIUDAD DE PRUEBA 1</div>
                <div class="value" id="totalCiudadUno">0</div>
            </div>
            <div class="stat-card">
                <div class="label">Ciudad de prueba 2</div>
                <div class="value" id="totalCiudadDos">0</div>
            </div>
            <div class="stat-card">
                <div class="label">Citas Programadas</div>
                <div class="value" id="totalCitas">0</div>
            </div>
            <div class="stat-card">
                <div class="label">Llamadas</div>
                <div class="value" id="totalLlamadas">0</div>
            </div>
        </div>
        
        <!-- Tabla de Resultados -->
        <div class="table-container">
            <table id="tablaReporte">
                <thead>
                    <tr>
                        <th>Paciente</th>
                        <th>Tipo Doc</th>
                        <th>N° Documento</th>
                        <th>Teléfono</th>
                        <th>Ciudad</th>
                        <th>Fecha Cita</th>
                        <th>Hora Cita</th>
                        <th>Fecha Registro</th>
                        <th>Ext. Agente</th>
                        <th>Tipificación</th>
                        <th>Especialidad</th>
                        <th>Médico</th>
                        <th>Sede</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaBody">
                    <tr>
                        <td colspan="15" class="no-data">
                            <i class="fas fa-database fa-3x" style="margin-bottom: 10px;"></i>
                            <p>Cargando datos...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <!-- Paginación -->
            <div class="paginacion-info" id="paginacionInfo" style="display: none;">
                <div class="rango-info" id="rangoInfo"></div>
                <div class="paginacion-pages" id="paginacionPages"></div>
            </div>
        </div>
        
        <div class="footer">
            <p>Reporte de Pacientes y Citas v2.0</p>
            <p>Usuario: <?php echo htmlspecialchars($usuario['nombre']); ?> | Rol: <?php echo htmlspecialchars($usuario['rol']); ?></p>
        </div>
    </div>
    
    <script>
        // ============================================
        // VARIABLES GLOBALES
        // ============================================
        let filtrosVisibles = true;
        let datosCompletos = [];
        let datosOriginales = [];
        let datosFiltrados = [];
        
        // Variables de paginación
        let paginaActual = 1;
        let registrosPorPagina = 25;
        let totalPaginas = 1;
        
        // ============================================
        // FUNCIÓN PARA CONVERTIR A MAYÚSCULAS
        // ============================================
        function mayusculas(e) {
            e.value = e.value.toUpperCase();
        }
        
        // ============================================
        // TOAST NOTIFICATIONS
        // ============================================
        function mostrarToast(mensaje, tipo = 'success', tiempo = 5000) {
            const container = document.getElementById('toastContainer');
            
            const toast = document.createElement('div');
            toast.className = `toast toast-${tipo}`;
            
            let icono = '';
            switch(tipo) {
                case 'success': icono = 'fa-check-circle'; break;
                case 'error': icono = 'fa-exclamation-circle'; break;
                case 'info': icono = 'fa-info-circle'; break;
                case 'warning': icono = 'fa-exclamation-triangle'; break;
                default: icono = 'fa-check-circle';
            }
            
            let titulo = '';
            switch(tipo) {
                case 'success': titulo = 'ÉXITO'; break;
                case 'error': titulo = 'ERROR'; break;
                case 'info': titulo = 'INFORMACIÓN'; break;
                case 'warning': titulo = 'ADVERTENCIA'; break;
            }
            
            toast.innerHTML = `
                <i class="fas ${icono}"></i>
                <div style="flex: 1;">
                    <strong style="font-size: 16px; display: block; margin-bottom: 3px;">${titulo}</strong>
                    <span style="font-size: 14px; opacity: 0.95;">${mensaje}</span>
                </div>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, tiempo);
        }
        
        // ============================================
        // FUNCIONES DE INTERFAZ
        // ============================================
        function toggleFiltros() {
            const content = document.getElementById('filtrosContent');
            const icon = document.getElementById('toggleIcon');
            
            if (filtrosVisibles) {
                content.style.display = 'none';
                icon.className = 'fas fa-chevron-right';
            } else {
                content.style.display = 'block';
                icon.className = 'fas fa-chevron-down';
            }
            
            filtrosVisibles = !filtrosVisibles;
        }
        
        // ============================================
        // FUNCIÓN PARA DETERMINAR CIUDAD
        // ============================================
        function determinarCiudad(sede, ciudadPaciente) {
            if (ciudadPaciente && ciudadPaciente.trim() !== '') {
                return ciudadPaciente.toUpperCase().trim();
            }
            
            if (sede) {
                const sedeUpper = sede.toUpperCase();
                if (sedeUpper.includes('CIUDAD DE PRUEBA 1') || sedeUpper.includes('SEDE DE PRUEBA 1')) {
                    return 'CIUDAD DE PRUEBA 1';
                }
                if (sedeUpper.includes('SEDE DE PRUEBA 2')) {
                    return 'CIUDAD DE PRUEBA 2';
                }
            }
            
            return 'CIUDAD DE PRUEBA 1';
        }
        
        function tieneActividad(row) {
            return row.fecha_registro && 
                   row.fecha_registro !== null && 
                   row.fecha_registro !== '' && 
                   row.fecha_registro !== '-' &&
                   row.fecha_registro.trim() !== '';
        }
        
        // ============================================
        // CARGA DE DATOS
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            cargarDatos();
        });
        
        async function cargarDatos() {
            const tbody = document.getElementById('tablaBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="15" class="loading">
                        <div class="spinner"></div>
                        <p>Cargando datos...</p>
                    </td>
                </tr>
            `;
            
            try {
                const response = await fetch('api.php?action=reporte_completo');
                const data = await response.json();
                
                if (data.success) {
                    datosOriginales = data.datos || [];
                    
                    // ORDENAR POR FECHA DE REGISTRO MÁS RECIENTE PRIMERO
                    datosOriginales.sort((a, b) => {
                        if (!a.fecha_registro) return 1;
                        if (!b.fecha_registro) return -1;
                        return new Date(b.fecha_registro) - new Date(a.fecha_registro);
                    });
                    
                    aplicarFiltrosLocales();
                } else {
                    throw new Error(data.message || 'Error al cargar datos');
                }
            } catch (error) {
                console.error('Error:', error);
                tbody.innerHTML = `
                    <tr>
                        <td colspan="15" class="no-data">
                            <i class="fas fa-exclamation-triangle fa-3x" style="color: #dc3545; margin-bottom: 10px;"></i>
                            <p>Error al cargar los datos: ${error.message}</p>
                        </td>
                    </tr>
                `;
            }
        }
        
        // ============================================
        // FILTROS LOCALES
        // ============================================
        function aplicarFiltrosLocales() {
            const ocultarSinActividad = document.getElementById('ocultarSinActividad').checked;
            
            let datosFiltradosTemp = [...datosOriginales];
            
            // Filtro de ocultar sin actividad
            if (ocultarSinActividad) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => tieneActividad(row));
            }
            
            // Filtros de texto
            const nombre = document.getElementById('filtroNombre')?.value.toUpperCase().trim();
            if (nombre) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => 
                    (row.nombre && row.nombre.toUpperCase().includes(nombre)) ||
                    (row.apellido && row.apellido.toUpperCase().includes(nombre))
                );
            }
            
            const tipoDoc = document.getElementById('filtroTipoDoc')?.value;
            if (tipoDoc) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => row.tipo_documento === tipoDoc);
            }
            
            const documento = document.getElementById('filtroDocumento')?.value.trim();
            if (documento) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => 
                    row.documento_identificacion && row.documento_identificacion.includes(documento)
                );
            }
            
            const telefono = document.getElementById('filtroTelefono')?.value.trim();
            if (telefono) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => 
                    row.telefono && row.telefono.includes(telefono)
                );
            }
            
            const ciudad = document.getElementById('filtroCiudad')?.value;
            if (ciudad) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => {
                    const rowCiudad = determinarCiudad(row.sede, row.ciudad);
                    return rowCiudad === ciudad;
                });
            }
            
            const especialidad = document.getElementById('filtroEspecialidad')?.value;
            if (especialidad) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => row.especialidad === especialidad);
            }
            
            const medico = document.getElementById('filtroMedico')?.value.toUpperCase().trim();
            if (medico) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => 
                    row.medico && row.medico.toUpperCase().includes(medico)
                );
            }
            
            const sede = document.getElementById('filtroSede')?.value;
            if (sede) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => row.sede === sede);
            }
            
            const agente = document.getElementById('filtroAgente')?.value.trim();
            if (agente) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => 
                    row.agente && row.agente.includes(agente)
                );
            }
            
            const tipificacion = document.getElementById('filtroTipificacion')?.value;
            if (tipificacion) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => row.tipificacion === tipificacion);
            }
            
            const horaCita = document.getElementById('filtroHoraCita')?.value;
            if (horaCita) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => {
                    if (!row.hora_cita) return false;
                    return row.hora_cita.substring(0,5) === horaCita;
                });
            }
            
            // ============================================
            // FILTROS DE FECHA
            // ============================================
            function normalizarFecha(fechaStr) {
                if (!fechaStr) return null;
                
                if (fechaStr.includes('-') && fechaStr.split('-').length === 3) {
                    return fechaStr;
                }
                
                if (fechaStr.includes('/')) {
                    const partes = fechaStr.split('/');
                    if (partes.length === 3) {
                        const dia = partes[0].padStart(2, '0');
                        const mes = partes[1].padStart(2, '0');
                        const anio = partes[2];
                        return `${anio}-${mes}-${dia}`;
                    }
                }
                
                return null;
            }
            
            // Filtro de Fecha Cita
            const fechaCitaDesde = document.getElementById('filtroFechaCitaDesde')?.value;
            const fechaCitaHasta = document.getElementById('filtroFechaCitaHasta')?.value;
            
            if (fechaCitaDesde || fechaCitaHasta) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => {
                    if (!row.fecha_cita) return false;
                    
                    const fechaRegistroNorm = normalizarFecha(row.fecha_cita);
                    if (!fechaRegistroNorm) return true;
                    
                    if (fechaCitaDesde && !fechaCitaHasta) {
                        const fechaDesdeNorm = normalizarFecha(fechaCitaDesde);
                        return fechaRegistroNorm >= fechaDesdeNorm;
                    }
                    
                    if (!fechaCitaDesde && fechaCitaHasta) {
                        const fechaHastaNorm = normalizarFecha(fechaCitaHasta);
                        return fechaRegistroNorm <= fechaHastaNorm;
                    }
                    
                    if (fechaCitaDesde && fechaCitaHasta) {
                        const fechaDesdeNorm = normalizarFecha(fechaCitaDesde);
                        const fechaHastaNorm = normalizarFecha(fechaCitaHasta);
                        return fechaRegistroNorm >= fechaDesdeNorm && fechaRegistroNorm <= fechaHastaNorm;
                    }
                    
                    return true;
                });
            }
            
            // Filtro de Fecha Registro
            const fechaRegDesde = document.getElementById('filtroFechaRegDesde')?.value;
            const fechaRegHasta = document.getElementById('filtroFechaRegHasta')?.value;
            
            if (fechaRegDesde || fechaRegHasta) {
                datosFiltradosTemp = datosFiltradosTemp.filter(row => {
                    if (!row.fecha_registro) return false;
                    
                    const partes = row.fecha_registro.split(' ');
                    if (partes.length === 0) return false;
                    
                    const fechaRegistroNorm = normalizarFecha(partes[0].trim());
                    if (!fechaRegistroNorm) return true;
                    
                    if (fechaRegDesde && !fechaRegHasta) {
                        const fechaDesdeNorm = normalizarFecha(fechaRegDesde);
                        return fechaRegistroNorm >= fechaDesdeNorm;
                    }
                    
                    if (!fechaRegDesde && fechaRegHasta) {
                        const fechaHastaNorm = normalizarFecha(fechaRegHasta);
                        return fechaRegistroNorm <= fechaHastaNorm;
                    }
                    
                    if (fechaRegDesde && fechaRegHasta) {
                        const fechaDesdeNorm = normalizarFecha(fechaRegDesde);
                        const fechaHastaNorm = normalizarFecha(fechaRegHasta);
                        return fechaRegistroNorm >= fechaDesdeNorm && fechaRegistroNorm <= fechaHastaNorm;
                    }
                    
                    return true;
                });
            }
            
            datosFiltrados = datosFiltradosTemp;
            
            // Calcular paginación
            totalPaginas = Math.ceil(datosFiltrados.length / registrosPorPagina) || 1;
            paginaActual = 1;
            
            actualizarPaginacion();
            actualizarTabla();
            actualizarEstadisticas(datosFiltrados);
            
            document.getElementById('totalRegistrosInfo').textContent = `(Total: ${datosFiltrados.length} registros)`;
        }
        
        // ============================================
        // FUNCIONES DE PAGINACIÓN
        // ============================================
        function actualizarPaginacion() {
            const paginacionInfo = document.getElementById('paginacionInfo');
            const tabsContainer = document.getElementById('tabsContainer');
            const pageTabs = document.getElementById('pageTabs');
            
            if (datosFiltrados.length === 0) {
                paginacionInfo.style.display = 'none';
                tabsContainer.style.display = 'none';
                return;
            }
            
            paginacionInfo.style.display = 'flex';
            tabsContainer.style.display = 'block';
            
            // Actualizar información de rango
            const inicio = (paginaActual - 1) * registrosPorPagina + 1;
            const fin = Math.min(paginaActual * registrosPorPagina, datosFiltrados.length);
            document.getElementById('rangoInfo').innerHTML = 
                `<i class="fas fa-list"></i> Mostrando <strong>${inicio}-${fin}</strong> de <strong>${datosFiltrados.length}</strong> registros`;
            
            // Generar pestañas de páginas
            let tabsHtml = '';
            tabsHtml += `<div class="tab ${paginaActual === 1 ? 'active' : ''}" onclick="irPagina(1)"><i class="fas fa-chevron-left"></i></div>`;
            
            // Mostrar máximo 10 pestañas de páginas
            const maxTabs = 10;
            let inicioPagina = Math.max(1, paginaActual - Math.floor(maxTabs / 2));
            let finPagina = Math.min(totalPaginas, inicioPagina + maxTabs - 1);
            
            if (finPagina - inicioPagina + 1 < maxTabs) {
                inicioPagina = Math.max(1, finPagina - maxTabs + 1);
            }
            
            for (let i = inicioPagina; i <= finPagina; i++) {
                tabsHtml += `<div class="tab ${paginaActual === i ? 'active' : ''}" onclick="irPagina(${i})">${i}</div>`;
            }
            
            tabsHtml += `<div class="tab ${paginaActual === totalPaginas ? 'active' : ''}" onclick="irPagina(${totalPaginas})"><i class="fas fa-chevron-right"></i></div>`;
            
            pageTabs.innerHTML = tabsHtml;
            
            // Generar botones de paginación numérica
            const paginacionPages = document.getElementById('paginacionPages');
            let pagesHtml = '';
            
            pagesHtml += `<button class="page-btn" onclick="irPagina(1)" ${paginaActual === 1 ? 'disabled' : ''}><i class="fas fa-angle-double-left"></i></button>`;
            pagesHtml += `<button class="page-btn" onclick="irPagina(${paginaActual - 1})" ${paginaActual === 1 ? 'disabled' : ''}><i class="fas fa-angle-left"></i></button>`;
            
            for (let i = inicioPagina; i <= finPagina; i++) {
                pagesHtml += `<button class="page-btn ${paginaActual === i ? 'active' : ''}" onclick="irPagina(${i})">${i}</button>`;
            }
            
            pagesHtml += `<button class="page-btn" onclick="irPagina(${paginaActual + 1})" ${paginaActual === totalPaginas ? 'disabled' : ''}><i class="fas fa-angle-right"></i></button>`;
            pagesHtml += `<button class="page-btn" onclick="irPagina(${totalPaginas})" ${paginaActual === totalPaginas ? 'disabled' : ''}><i class="fas fa-angle-double-right"></i></button>`;
            
            paginacionPages.innerHTML = pagesHtml;
        }
        
        function irPagina(pagina) {
            if (pagina < 1 || pagina > totalPaginas || pagina === paginaActual) return;
            paginaActual = pagina;
            actualizarPaginacion();
            actualizarTabla();
        }
        
        // ============================================
        // ACTUALIZAR TABLA
        // ============================================
        function actualizarTabla() {
            const tbody = document.getElementById('tablaBody');
            
            if (!datosFiltrados || datosFiltrados.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="15" class="no-data">
                            <i class="fas fa-search fa-3x" style="color: #6c757d; margin-bottom: 10px;"></i>
                            <p>No hay registros que coincidan con los filtros seleccionados</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            const inicio = (paginaActual - 1) * registrosPorPagina;
            const fin = inicio + registrosPorPagina;
            const datosPagina = datosFiltrados.slice(inicio, fin);
            
            let html = '';
            datosPagina.forEach((row) => {
                const ciudad = determinarCiudad(row.sede, row.ciudad);
                const badgeClass = ciudad === 'CIUDAD DE PRUEBA 1' ? 'badge-ciudadUno' : 'badge-ciudadDos';
                const tieneAct = tieneActividad(row);
                
                html += `
                    <tr>
                        <td><strong>${row.nombre || ''} ${row.apellido || ''}</strong></td>
                        <td>${row.tipo_documento || '-'}</td>
                        <td>${row.documento_identificacion || '-'}</td>
                        <td>${row.telefono || '-'}</td>
                        <td>
                            <span class="badge-ciudad ${badgeClass}">
                                <i class="fas ${ciudad === 'CIUDAD DE PRUEBA 1' ? 'fa-mountain' : 'fa-industry'}"></i>
                                ${ciudad}
                            </span>
                        </td>
                        <td>${row.fecha_cita || '-'}</td>
                        <td>${row.hora_cita ? row.hora_cita.substring(0,5) : '-'}</td>
                        <td>${row.fecha_registro || '-'}</td>
                        <td>${row.agente || '-'}</td>
                        <td>
                            ${!tieneAct ? 
                                `<span class="badge-creacion"><i class="fas fa-user-plus"></i> CREACION DE USUARIO</span>` : 
                                row.tipificacion ? 
                                    `<span class="badge-tipificacion">${row.tipificacion}</span>` : 
                                    '<span class="badge-creacion">CREACION DE USUARIO</span>'}
                        </td>
                        <td>${row.especialidad || '-'}</td>
                        <td>${row.medico || '-'}</td>
                        <td>${row.sede ? (row.sede.length > 30 ? row.sede.substring(0,30) + '...' : row.sede) : '-'}</td>
                        <td>
                            ${tieneAct ? 
                                '<span style="color: #28a745;"><i class="fas fa-check-circle"></i> ACTIVO</span>' : 
                                '<span style="color: #ff9800;"><i class="fas fa-user-clock"></i> SOLO CREADO</span>'}
                        </td>
                        <td class="acciones-cell">
                            <button onclick="editarRegistro(${row.id})" class="btn-accion btn-editar" title="Editar paciente">
                                <i class="fas fa-user-edit"></i>
                            </button>
                            <button onclick="editarLlamada(${row.registro_id})" class="btn-accion" style="background: #17a2b8; color: white;" title="Editar llamada/cita">
                                <i class="fas fa-phone-alt"></i>
                            </button>
                            <button onclick="eliminarRegistro(${row.id}, '${row.nombre || ''} ${row.apellido || ''}')" class="btn-accion btn-eliminar" title="Eliminar paciente">
                                <i class="fas fa-trash"></i>
                            </button>
                            <button onclick="verDetalle(${row.id})" class="btn-accion btn-ver" title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }
        
        function actualizarEstadisticas(datos) {
            const total = datos.length;
            let ciudadUno = 0;
            let ciudadDos = 0;
            let citas = 0;
            let llamadas = 0;
            
            datos.forEach(row => {
                const ciudad = determinarCiudad(row.sede, row.ciudad);
                if (ciudad === 'CIUDAD DE PRUEBA 1') ciudadUno++;
                else ciudadDos++;
                
                if (row.fecha_cita && row.fecha_cita !== '') citas++;
                if (row.tipificacion && row.tipificacion !== '') llamadas++;
            });
            
            document.getElementById('totalRegistros').textContent = total;
            document.getElementById('totalCiudadUno').textContent = ciudadUno;
            document.getElementById('totalCiudadDos').textContent = ciudadDos;
            document.getElementById('totalCitas').textContent = citas;
            document.getElementById('totalLlamadas').textContent = llamadas;
        }
        
        // ============================================
        // FUNCIONES DE FILTROS
        // ============================================
        function aplicarFiltros() {
            aplicarFiltrosLocales();
        }
        
        function limpiarFiltros() {
            document.querySelectorAll('.filtro-group input, .filtro-group select').forEach(input => {
                if (input.type !== 'checkbox') {
                    input.value = '';
                }
            });
            document.getElementById('ocultarSinActividad').checked = false;
            aplicarFiltrosLocales();
            mostrarToast('Filtros limpiados', 'info');
        }
        
        function verTodosRegistros() {
            document.querySelectorAll('.filtro-group input, .filtro-group select').forEach(input => {
                if (input.type !== 'checkbox') {
                    input.value = '';
                }
            });
            document.getElementById('ocultarSinActividad').checked = false;
            aplicarFiltrosLocales();
        }
        
        // ============================================
        // FUNCIONES CRUD
        // ============================================
        
        function editarRegistro(id) {
            const registro = datosFiltrados.find(r => r.id == id);
            if (registro) {
                document.getElementById('edit_id').value = registro.id;
                document.getElementById('edit_tipo_documento').value = registro.tipo_documento || 'CC';
                document.getElementById('edit_documento').value = registro.documento_identificacion || '';
                document.getElementById('edit_nombre').value = registro.nombre || '';
                document.getElementById('edit_apellido').value = registro.apellido || '';
                document.getElementById('edit_telefono').value = registro.telefono || '';
                document.getElementById('edit_ciudad').value = registro.ciudad || 'CIUDAD DE PRUEBA 1';
                
                document.getElementById('modalEdicion').style.display = 'flex';
            }
        }
        
        function cerrarModal() {
            document.getElementById('modalEdicion').style.display = 'none';
        }
        
        async function guardarEdicion() {
            const id = document.getElementById('edit_id').value;
            
            if (!id) {
                mostrarToast('Error: ID no válido', 'error');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'actualizar_paciente');
            formData.append('paciente_id', id);
            formData.append('id', id);
            formData.append('tipo_documento', document.getElementById('edit_tipo_documento').value);
            formData.append('documento_identificacion', document.getElementById('edit_documento').value.trim());
            formData.append('nombre', document.getElementById('edit_nombre').value.trim().toUpperCase());
            formData.append('apellido', document.getElementById('edit_apellido').value.trim().toUpperCase());
            formData.append('telefono_principal', document.getElementById('edit_telefono').value.trim());
            formData.append('ciudad', document.getElementById('edit_ciudad').value);
            
            try {
                mostrarToast('Actualizando paciente...', 'info');
                
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    mostrarToast('✅ Paciente actualizado correctamente', 'success');
                    cerrarModal();
                    cargarDatos();
                } else {
                    mostrarToast('❌ ' + result.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarToast('Error de conexión', 'error');
            }
        }
        
        // ============================================
        // EDITAR REGISTRO DE LLAMADA
        // ============================================
        function editarLlamada(registroId) {
            if (!registroId) {
                mostrarToast('Este registro no tiene datos de llamada para editar', 'warning');
                return;
            }
            
            const registro = datosFiltrados.find(r => r.registro_id == registroId);
            if (registro) {
                document.getElementById('edit_llamada_id').value = registro.registro_id || '';
                document.getElementById('edit_fecha_cita').value = registro.fecha_cita || '';
                document.getElementById('edit_hora_cita').value = registro.hora_cita || '';
                document.getElementById('edit_especialidad').value = registro.especialidad || '';
                document.getElementById('edit_medico').value = registro.medico || '';
                document.getElementById('edit_sede').value = registro.sede || '';
                document.getElementById('edit_tipificacion').value = registro.tipificacion || '';
                document.getElementById('edit_observaciones').value = registro.observaciones || '';
                
                document.getElementById('modalEdicionLlamada').style.display = 'flex';
            } else {
                mostrarToast('No se encontraron datos del registro', 'error');
            }
        }
        
        async function guardarEdicionLlamada() {
            const id = document.getElementById('edit_llamada_id').value;
            
            if (!id) {
                mostrarToast('Error: ID de registro no válido', 'error');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'actualizar_llamada');
            formData.append('registro_id', id);
            formData.append('fecha_cita', document.getElementById('edit_fecha_cita').value);
            formData.append('hora_cita', document.getElementById('edit_hora_cita').value);
            formData.append('especialidad', document.getElementById('edit_especialidad').value);
            formData.append('medico', document.getElementById('edit_medico').value);
            formData.append('sede', document.getElementById('edit_sede').value);
            formData.append('tipificacion', document.getElementById('edit_tipificacion').value);
            formData.append('observaciones', document.getElementById('edit_observaciones').value);
            
            try {
                mostrarToast('Actualizando registro...', 'info');
                
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    mostrarToast('✅ Registro actualizado correctamente', 'success');
                    cerrarModalLlamada();
                    cargarDatos();
                } else {
                    mostrarToast('❌ ' + result.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarToast('Error de conexión', 'error');
            }
        }
        
        function cerrarModalLlamada() {
            document.getElementById('modalEdicionLlamada').style.display = 'none';
        }
        
        function eliminarRegistro(id, nombre) {
            if (confirm(`¿Está SEGURO de eliminar al paciente "${nombre}"?\n\nEsta acción NO se puede deshacer y eliminará TODOS sus registros de llamadas y citas.`)) {
                eliminarPaciente(id);
            }
        }
        
        async function eliminarPaciente(id) {
            try {
                mostrarToast('Eliminando paciente...', 'info');
                
                const formData = new FormData();
                formData.append('action', 'eliminar_paciente');
                formData.append('paciente_id', id);
                formData.append('id', id);
                
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    mostrarToast('✅ Paciente eliminado correctamente', 'success');
                    cargarDatos();
                } else {
                    mostrarToast('❌ ' + result.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarToast('Error de conexión', 'error');
            }
        }
        
        function verDetalle(id) {
            const registro = datosFiltrados.find(r => r.id == id);
            if (registro) {
                const ciudad = determinarCiudad(registro.sede, registro.ciudad);
                const tieneAct = tieneActividad(registro);
                const estado = tieneAct ? 'CON ACTIVIDAD' : 'SOLO CREADO';
                const tipificacion = !tieneAct ? 'CREACION DE USUARIO' : (registro.tipificacion || 'N/A');
                
                alert(`
                    📋 DETALLE DEL REGISTRO
                    ======================
                    
                    👤 PACIENTE:
                    ${registro.nombre || ''} ${registro.apellido || ''}
                    
                    📄 DOCUMENTO:
                    ${registro.tipo_documento || ''} - ${registro.documento_identificacion || ''}
                    
                    📞 TELÉFONO:
                    ${registro.telefono || ''}
                    
                    🏙️ CIUDAD:
                    ${ciudad}
                    
                    📊 ESTADO:
                    ${estado}
                    
                    📅 FECHA REGISTRO:
                    ${registro.fecha_registro || 'SIN REGISTRO'}
                    
                    👤 AGENTE:
                    ${registro.agente || 'N/A'}
                    
                    🏷️ TIPIFICACIÓN:
                    ${tipificacion}
                    
                    ${registro.fecha_cita ? `\n📆 FECHA CITA: ${registro.fecha_cita}` : ''}
                    ${registro.hora_cita ? `⏰ HORA CITA: ${registro.hora_cita}` : ''}
                    ${registro.especialidad ? `\n⚕️ ESPECIALIDAD: ${registro.especialidad}` : ''}
                    ${registro.medico ? `👨‍⚕️ MÉDICO: ${registro.medico}` : ''}
                    ${registro.sede ? `🏥 SEDE: ${registro.sede}` : ''}
                `);
            }
        }
        
        // ============================================
        // EXPORTAR A EXCEL
        // ============================================
        function exportarExcel() {
            if (datosFiltrados.length === 0) {
                alert('No hay datos para exportar');
                return;
            }
            
            let csv = "REPORTE DE PACIENTES Y CITAS\n";
            csv += `Fecha Exportación: ${new Date().toLocaleDateString('es-ES')} ${new Date().toLocaleTimeString('es-ES')}\n`;
            csv += `Total Registros: ${datosFiltrados.length}\n\n`;
            
            csv += "Paciente,Tipo Documento,N° Documento,Teléfono,Ciudad,Fecha Cita,Hora Cita,Fecha Registro,Ext. Agente,Tipificación,Especialidad,Médico,Sede,Estado\n";
            
            datosFiltrados.forEach((row) => {
                const ciudad = determinarCiudad(row.sede, row.ciudad);
                const tieneAct = tieneActividad(row);
                const estado = tieneAct ? 'Activo' : 'Solo creado';
                const tipificacion = !tieneAct ? 'CREACION DE USUARIO' : (row.tipificacion || '');
                
                csv += `"${row.nombre || ''} ${row.apellido || ''}",`;
                csv += `"${row.tipo_documento || ''}",`;
                csv += `"${row.documento_identificacion || ''}",`;
                csv += `"${row.telefono || ''}",`;
                csv += `"${ciudad}",`;
                csv += `"${row.fecha_cita || ''}",`;
                csv += `"${row.hora_cita || ''}",`;
                csv += `"${row.fecha_registro || ''}",`;
                csv += `"${row.agente || ''}",`;
                csv += `"${tipificacion}",`;
                csv += `"${row.especialidad || ''}",`;
                csv += `"${row.medico || ''}",`;
                csv += `"${row.sede || ''}",`;
                csv += `"${estado}"\n`;
            });
            
            const blob = new Blob(["\ufeff" + csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', `reporte_pacientes_${new Date().toISOString().split('T')[0]}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }
        
        // ============================================
        // EXPORTAR A PDF
        // ============================================
        function exportarPDF() {
            if (datosFiltrados.length === 0) {
                alert('No hay datos para exportar');
                return;
            }
            
            const ventana = window.open('', '_blank');
            ventana.document.write(`
                <html>
                <head>
                    <title>Reporte de Pacientes</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        h1 { color: #1e2b4f; }
                        table { border-collapse: collapse; width: 100%; font-size: 10px; }
                        th { background: #1e2b4f; color: white; padding: 4px; }
                        td { border: 1px solid #ddd; padding: 3px; }
                        .header { margin-bottom: 20px; }
                        .fecha { color: #666; margin-bottom: 20px; }
                        .activo { color: green; }
                        .creacion { color: #ff9800; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>Reporte de Pacientes y Citas</h1>
                        <div class="fecha">Fecha: ${new Date().toLocaleDateString('es-ES')} ${new Date().toLocaleTimeString('es-ES')}</div>
                        <div>Total Registros: ${datosFiltrados.length}</div>
                        <div>Ordenados por: Más recientes primero</div>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th>Doc</th>
                                <th>N° Doc</th>
                                <th>Teléfono</th>
                                <th>Ciudad</th>
                                <th>Fecha Cita</th>
                                <th>Hora</th>
                                <th>Fecha Reg</th>
                                <th>Agente</th>
                                <th>Tipificación</th>
                                <th>Especialidad</th>
                                <th>Médico</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
            `);
            
            datosFiltrados.slice(0, 200).forEach((row) => {
                const ciudad = determinarCiudad(row.sede, row.ciudad);
                const tieneAct = tieneActividad(row);
                const estado = tieneAct ? 'Activo' : 'Solo creado';
                const estadoClass = tieneAct ? 'activo' : 'creacion';
                const tipificacion = !tieneAct ? 'CREACION' : (row.tipificacion || '');
                
                ventana.document.write(`
                    <tr>
                        <td>${row.nombre || ''} ${row.apellido || ''}</td>
                        <td>${row.tipo_documento || ''}</td>
                        <td>${row.documento_identificacion || ''}</td>
                        <td>${row.telefono || ''}</td>
                        <td>${ciudad}</td>
                        <td>${row.fecha_cita || ''}</td>
                        <td>${row.hora_cita ? row.hora_cita.substring(0,5) : ''}</td>
                        <td>${row.fecha_registro ? row.fecha_registro.split(' ')[0] : ''}</td>
                        <td>${row.agente || ''}</td>
                        <td>${tipificacion}</td>
                        <td>${row.especialidad || ''}</td>
                        <td>${row.medico ? (row.medico.length > 20 ? row.medico.substring(0,20) + '...' : row.medico) : ''}</td>
                        <td class="${estadoClass}">${estado}</td>
                    </tr>
                `);
            });
            
            ventana.document.write(`
                        </tbody>
                    </table>
                    <p style="margin-top: 20px; color: #666;">* Mostrando primeros 200 registros</p>
                </body>
                </html>
            `);
            
            ventana.document.close();
            ventana.print();
        }
    </script>
</body>
</html>