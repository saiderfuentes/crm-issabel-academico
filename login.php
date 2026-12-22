<?php
// login.php - Procesa el inicio de sesión
require_once 'config.php';

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si ya hay una sesión activa
if (verificarSesion()) {
    header('Location: reporte_pacientes.php');
    exit();
}

// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Si no es POST, mostrar el formulario de login
    $usuario = $_GET['usuario'] ?? '';
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - CRM Issabel</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #1e2b4f 0%, #2c3e50 100%);
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            
            .login-container {
                background: white;
                border-radius: 20px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
                width: 100%;
                max-width: 400px;
                padding: 40px;
                animation: slideIn 0.5s ease;
            }
            
            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateY(-30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .login-header {
                text-align: center;
                margin-bottom: 30px;
            }
            
            .login-header i {
                font-size: 60px;
                color: #1e2b4f;
                margin-bottom: 15px;
            }
            
            .login-header h1 {
                color: #1e2b4f;
                font-size: 24px;
                margin-bottom: 5px;
            }
            
            .login-header p {
                color: #6c757d;
                font-size: 14px;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            label {
                display: block;
                margin-bottom: 8px;
                font-weight: 600;
                color: #2c3e50;
                font-size: 13px;
                text-transform: uppercase;
            }
            
            label i {
                margin-right: 8px;
                color: #667eea;
            }
            
            .input-group {
                position: relative;
            }
            
            .input-group i {
                position: absolute;
                left: 15px;
                top: 50%;
                transform: translateY(-50%);
                color: #6c757d;
            }
            
            input {
                width: 100%;
                padding: 14px 16px 14px 45px;
                border: 2px solid #e9ecef;
                border-radius: 12px;
                font-size: 15px;
                transition: all 0.3s;
            }
            
            input:focus {
                border-color: #667eea;
                outline: none;
                box-shadow: 0 0 0 4px rgba(102,126,234,0.1);
            }
            
            .btn {
                width: 100%;
                padding: 14px;
                border: none;
                border-radius: 12px;
                font-size: 15px;
                font-weight: 600;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                text-transform: uppercase;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                transition: all 0.3s;
            }
            
            .btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 25px rgba(102,126,234,0.4);
            }
            
            .btn:active {
                transform: translateY(0);
            }
            
            .error-message {
                background: #f8d7da;
                border-left: 4px solid #dc3545;
                color: #721c24;
                padding: 12px 15px;
                border-radius: 8px;
                margin-bottom: 20px;
                font-size: 14px;
                display: flex;
                align-items: center;
                gap: 10px;
                animation: shake 0.5s ease;
            }
            
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                20%, 40%, 60%, 80% { transform: translateX(5px); }
            }
            
            .error-message i {
                font-size: 18px;
            }
            
            .success-message {
                background: #d4edda;
                border-left: 4px solid #28a745;
                color: #155724;
                padding: 12px 15px;
                border-radius: 8px;
                margin-bottom: 20px;
                font-size: 14px;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            
            .success-message i {
                font-size: 18px;
                color: #28a745;
            }
            
            .login-footer {
                margin-top: 30px;
                text-align: center;
                color: #6c757d;
                font-size: 12px;
                padding-top: 20px;
                border-top: 1px solid #e9ecef;
            }
            
            .login-footer a {
                color: #667eea;
                text-decoration: none;
                font-weight: 600;
            }
            
            .login-footer a:hover {
                text-decoration: underline;
            }
            
            /* CLASE ELIMINADA - Info box con credenciales ya no existe */
            
            @media (max-width: 480px) {
                .login-container {
                    padding: 30px 20px;
                }
            }
        </style>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </head>
    <body>
        <div class="login-container">
            <div class="login-header">
                <i class="fas fa-file-alt"></i>
                <h1>CRM Issabel PBX</h1>
                <p>Acceso al módulo de reportes</p>
            </div>
            
            <?php
            // Mostrar mensaje de error si existe
            if (isset($_SESSION['login_error'])) {
                echo '<div class="error-message">';
                echo '<i class="fas fa-exclamation-circle"></i>';
                echo '<span>' . htmlspecialchars($_SESSION['login_error']) . '</span>';
                echo '</div>';
                unset($_SESSION['login_error']);
            }
            
            // Mostrar mensaje de éxito si existe
            if (isset($_SESSION['login_success'])) {
                echo '<div class="success-message">';
                echo '<i class="fas fa-check-circle"></i>';
                echo '<span>' . htmlspecialchars($_SESSION['login_success']) . '</span>';
                echo '</div>';
                unset($_SESSION['login_success']);
            }
            ?>
            
            <!-- INFO BOX ELIMINADO - Ya no se muestran las credenciales -->
            
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> USUARIO</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="usuario" required 
                               placeholder="Ingrese su usuario" autofocus
                               value="<?php echo htmlspecialchars($usuario); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> CONTRASEÑA</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" required 
                               placeholder="Ingrese su contraseña">
                    </div>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-sign-in-alt"></i>
                    INGRESAR
                </button>
            </form>
            
            <div class="login-footer">
                <p>Sistema de Reportes CRM</p>
                <p style="margin-top: 8px;">
                    <a href="index.html"><i class="fas fa-arrow-left"></i> Volver al CRM</a>
                </p>
                <p style="margin-top: 8px; font-size: 10px; color: #adb5bd;">
                    Versión 2.0 - Acceso restringido
                </p>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// ============================================
// PROCESAR EL LOGIN
// ============================================

$usuario = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';

// Validar que no estén vacíos
if (empty($usuario) || empty($password)) {
    $_SESSION['login_error'] = 'Por favor ingrese usuario y contraseña';
    header('Location: login.php');
    exit();
}

// Incluir configuración de usuarios
require_once 'config.php';

// Verificar credenciales
if (is_string($usuario) && is_string($password)
    && isset($usuarios_validos[$usuario]['password_hash'])
    && is_string($usuarios_validos[$usuario]['password_hash'])
    && password_verify($password, $usuarios_validos[$usuario]['password_hash'])) {
    // Login exitoso
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'username' => $usuario,
        'nombre' => $usuarios_validos[$usuario]['nombre'],
        'rol' => $usuarios_validos[$usuario]['rol']
    ];
    $_SESSION['login_time'] = time();
    
    header('Location: reporte_pacientes.php');
    exit();
} else {
    // Login fallido
    $_SESSION['login_error'] = 'Usuario o contraseña incorrectos';
    header('Location: login.php');
    exit();
}
?>