<?php
// logout.php - Cierra la sesión
require_once 'config.php';

// Destruir la sesión
session_destroy();

// Redirigir al login
header('Location: login.php');
exit();
?>