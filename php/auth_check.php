<?php
session_start();
// Incluye este archivo al inicio de páginas que deben estar protegidas.
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /WSS-GPS/php/login.php');
        exit;
    }
}

function require_admin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        // Puedes cambiar la redirección o mostrar un 403
        header('HTTP/1.1 403 Forbidden');
        echo "Acceso denegado. Solo administradores.";
        exit;
    }
}

function current_user() {
    if (!isset($_SESSION['user_id'])) return null;
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? null,
        'role' => $_SESSION['role'] ?? null,
    ];
}

?>
