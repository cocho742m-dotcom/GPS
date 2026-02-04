<?php
// Configuración central de base de datos
$db_host = '127.0.0.1';
$db_name = 'wss_gps';
$db_user = 'root';
$db_pass = '';

function get_mysqli() {
    global $db_host, $db_user, $db_pass, $db_name;
    $mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($mysqli->connect_error) {
        throw new Exception('MySQL connection error: ' . $mysqli->connect_error);
    }
    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}

function get_pdo() {
    global $db_host, $db_user, $db_pass, $db_name;
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
    return new PDO($dsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
}

?>
