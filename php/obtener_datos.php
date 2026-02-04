<?php
header('Content-Type: application/json');

try {
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    // Obtener estadísticas del día
    $fecha = date('Y-m-d');
    $stats = $conn->query("
        SELECT vehiculos_dentro, total_movimientos, movimiento_frecuente
        FROM estadisticas_diarias
        WHERE fecha = '$fecha'
    ")->fetch_assoc();

    // Obtener todos los movimientos
    $movimientos = $conn->query("
        SELECT 
            m.*,
            v.placa,
            b.nombre as buque_nombre
        FROM movimientos m
        JOIN vehiculos v ON m.vehiculo_id = v.id
        JOIN buques b ON m.buque_id = b.id
        ORDER BY m.fecha_ingreso DESC
        LIMIT 100
    ");

    $registros = [];
    while ($row = $movimientos->fetch_assoc()) {
        $registros[] = $row;
    }

    echo json_encode([
        'success' => true,
        'estadisticas' => $stats ?: [
            'vehiculos_dentro' => 0,
            'total_movimientos' => 0,
            'movimiento_frecuente' => 'N/A'
        ],
        'movimientos' => $registros
    ]);

    $conn->close();

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>