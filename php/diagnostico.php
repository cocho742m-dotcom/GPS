<?php
header('Content-Type: text/html; charset=UTF-8');

try {
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    echo "<h2>Diagnóstico de la tabla usuarios</h2>";
    
    // Mostrar estructura de la tabla
    $result = $conn->query("DESCRIBE usuarios");
    echo "<h3>Estructura de la tabla:</h3>";
    echo "<pre>";
    while($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
    
    // Mostrar usuarios existentes
    $result = $conn->query("SELECT id, usuario, password, rol FROM usuarios");
    echo "<h3>Usuarios existentes:</h3>";
    echo "<pre>";
    while($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>