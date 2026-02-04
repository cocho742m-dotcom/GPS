<?php
header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO alertas (vehiculo_id, tipo, descripcion, latitud, longitud) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issdd", 
        $data['vehiculo_id'],
        $data['tipo'],
        $data['descripcion'],
        $data['latitud'],
        $data['longitud']
    );

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception("Error al insertar: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>