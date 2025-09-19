<?php
// seguridad.php - controla acceso y roles
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// helper to check role
function require_role($needed) {
    if (!isset($_SESSION['rol'])) {
        return false;
    }
    return $_SESSION['rol'] === $needed;
}
?>