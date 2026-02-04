<?php
// Script de utilidad para crear un usuario admin desde la línea de comandos.
// Uso (PowerShell/CMD):
// php create_admin.php nombre contraseña

if (php_sapi_name() !== 'cli') {
    echo "Este script debe ejecutarse desde la línea de comandos.\n";
    exit;
}

$argv0 = $argv[0] ?? '';
if (!isset($argv[1]) || !isset($argv[2])) {
    echo "Uso: php $argv0 usuario contraseña\n";
    exit(1);
}
$user = $argv[1];
$pass = $argv[2];

require_once __DIR__ . '/db_users.php';

$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute([$user]);
if ($stmt->fetch()) {
    echo "El usuario ya existe.\n";
    exit(1);
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (username, password, role, created_at) VALUES (?, ?, "admin", NOW())');
$stmt->execute([$user, $hash]);

echo "Usuario admin '$user' creado con id: " . $pdo->lastInsertId() . "\n";
