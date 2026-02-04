<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

// Redirigir al panel de control
header('Location: code.html');
exit;
?>