<?php
echo "Iniciando configuracion de base de datos...\n";

$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = '';

// 1. Conectar a MySQL (sin seleccionar DB)
try {
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexion a MySQL exitosa.\n";
} catch (PDOException $e) {
    die("Error conectando a MySQL: " . $e->getMessage() . "\nVerifica que XAMPP MySQL este corriendo.");
}

// 2. Crear Base de Datos
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS wss_gps CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Base de datos 'wss_gps' verificada/creada.\n";
} catch (PDOException $e) {
    die("Error creando base de datos: " . $e->getMessage());
}

// 3. Seleccionar DB
$pdo->exec("USE wss_gps");

// 4. Crear tabla users
try {
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT NOT NULL AUTO_INCREMENT,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin','user') NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql);
    echo "Tabla 'users' verificada/creada.\n";
} catch (PDOException $e) {
    die("Error creando tabla users: " . $e->getMessage());
}

// 5. Crear usuario admin por defecto
$username = 'admin';
$password = 'admin123';

$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    echo "El usuario 'admin' ya existe.\n";
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    $stmt->execute([$username, $hash]);
    echo "Usuario 'admin' creado exitosamente (Pass: admin123).\n";
}

echo "Configuracion completada exitosamente.\n";
