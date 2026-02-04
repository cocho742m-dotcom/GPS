<?php
header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    // Insertar en tracking_historico
    $stmt = $conn->prepare("INSERT INTO tracking_historico (vehiculo_id, latitud, longitud, velocidad) VALUES (?, ?, ?, ?)");
    
    // Extraer el ID del vehículo de la placa
    $placa = $data['placa'];
    // Aquí puedes agregar lógica para obtener o crear el vehiculo_id basado en la placa
    $vehiculo_id = 1; // Por ahora usaremos un ID fijo para pruebas

    $stmt->bind_param("iddd", 
        $vehiculo_id,
        $data['latitud'],
        $data['longitud'],
        $data['velocidad']
    );

    if ($stmt->execute()) {
        // Si es un exceso de velocidad o una alerta, crear registro en tabla alertas
        if (strpos($data['tipo'], 'EXCESO DE VELOCIDAD') !== false) {
            $stmt_alerta = $conn->prepare("INSERT INTO alertas (vehiculo_id, tipo, descripcion, latitud, longitud, estado) VALUES (?, ?, ?, ?, ?, 'activa')");
            $stmt_alerta->bind_param("issdd",
                $vehiculo_id,
                $data['tipo'],
                $data['observaciones'],
                $data['latitud'],
                $data['longitud']
            );
            $stmt_alerta->execute();
            $stmt_alerta->close();
        }

        echo json_encode([
            'success' => true,
            'message' => 'Registro guardado correctamente'
        ]);
    } else {
        throw new Exception("Error al guardar el registro");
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