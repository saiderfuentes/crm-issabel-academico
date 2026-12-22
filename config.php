<?php
// config.php - Configuración de usuarios para el login
// Definir los usuarios y sus hashes mediante CRM_USUARIOS_JSON.

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// La copia académica se distribuye sin cuentas preconfiguradas.
$usuarios_validos = json_decode(getenv('CRM_USUARIOS_JSON') ?: '{}', true);
if (!is_array($usuarios_validos)) {
    $usuarios_validos = [];
}

// Tiempo de expiración de sesión (30 minutos)
define('SESSION_EXPIRE', 1800);

// Verificar si la sesión está activa
function verificarSesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Verificar si existe sesión
    if (!isset($_SESSION['usuario']) || !isset($_SESSION['login_time'])) {
        return false;
    }
    
    // Verificar tiempo de expiración
    if (time() - $_SESSION['login_time'] > SESSION_EXPIRE) {
        // Sesión expirada
        session_destroy();
        return false;
    }
    
    // Renovar tiempo de sesión
    $_SESSION['login_time'] = time();
    return true;
}

// Obtener información del usuario actual
function getUsuarioActual() {
    if (!verificarSesion()) {
        return null;
    }
    return $_SESSION['usuario'];
}
?>