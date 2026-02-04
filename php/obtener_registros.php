<?php
require_once 'db_config.php';
header('Content-Type: application/json');

try {
    $mysqli = get_mysqli();

    $query = "
        SELECT 
            m.id, 
            v.placa, 
            b.nombre as buque, 
            m.tipo_movimiento as tipo, 
            m.fecha_ingreso as fechaIngreso, 
            m.fecha_salida as fechaSalida, 
            m.observaciones, 
            m.foto_base64 as fotoBase64
        FROM movimientos m
        LEFT JOIN vehiculos v ON m.vehiculo_id = v.id
        LEFT JOIN buques b ON m.buque_id = b.id
        ORDER BY m.fecha_ingreso DESC
        LIMIT 100
    ";

    $result = $mysqli->query($query);

    $registros = [];
    while ($row = $result->fetch_assoc()) {
        $registros[] = $row;
    }

    echo json_encode($registros);

    $mysqli->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
