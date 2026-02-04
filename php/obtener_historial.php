<?php
header('Content-Type: application/json');

try {
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    $result = $conn->query("SELECT * FROM tracking_historico ORDER BY fecha DESC LIMIT 100");
    
    $registros = [];
    while ($row = $result->fetch_assoc()) {
        $registros[] = $row;
    }

    echo json_encode($registros);

    $conn->close();

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>