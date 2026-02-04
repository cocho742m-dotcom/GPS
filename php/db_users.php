<?php
// Conexión PDO a MySQL para el sistema de usuarios.
// Ajusta $db_name, $db_user y $db_pass según tu instalación XAMPP (por defecto root sin contraseña).
$db_host = '127.0.0.1';
$db_name = 'wss_gps'; // Cambia al nombre de tu base de datos
$db_user = 'root';
$db_pass = '';
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
$pdo = new PDO($dsn, $db_user, $db_pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
