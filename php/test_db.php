<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$db_config = [
    'host' => 'localhost',
    'user' => 'root',
    'password' => '',
    'database' => 'wss_gps'
];

try {
    $conn = new mysqli(
        $db_config['host'],
        $db_config['user'],
        $db_config['password'],
        $db_config['database']
    );

    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    echo "Conexión exitosa a la base de datos<br>";
    
    $result = $conn->query("SELECT * FROM usuarios");
    echo "Número de usuarios en la base de datos: " . $result->num_rows;

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>