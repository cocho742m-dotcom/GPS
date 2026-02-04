<?php
require_once 'db_config.php';
header('Content-Type: application/json');

try {
    $mysqli = get_mysqli();
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate required fields
    if (!isset($data['placa']) || !isset($data['tipo'])) {
        throw new Exception("Datos incompletos");
    }

    // 1. Verificar/Crear buque
    $buqueNombre = $data['buque_nombre'] ?? 'Sin Nombre';
    $stmt = $mysqli->prepare("INSERT IGNORE INTO buques (nombre) VALUES (?)");
    $stmt->bind_param("s", $buqueNombre);
    $stmt->execute();

    // Get ID
    $result = $mysqli->query("SELECT id FROM buques WHERE nombre = '" . $mysqli->real_escape_string($buqueNombre) . "'");
    $buque_id = $result->fetch_assoc()['id'];

    // 2. Verificar/Crear vehículo
    $placa = $data['placa'];
    $stmt = $mysqli->prepare("INSERT IGNORE INTO vehiculos (placa) VALUES (?)");
    $stmt->bind_param("s", $placa);
    $stmt->execute();

    $result = $mysqli->query("SELECT id FROM vehiculos WHERE placa = '" . $mysqli->real_escape_string($placa) . "'");
    $vehiculo_id = $result->fetch_assoc()['id'];

    // 3. Registrar movimiento
    $stmt = $mysqli->prepare("INSERT INTO movimientos (
        vehiculo_id, buque_id, tipo_movimiento, fecha_ingreso, fecha_salida,
        latitud, longitud, velocidad, foto_base64, observaciones
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // Handle optional fields
    $fechaSalida = !empty($data['fecha_salida']) ? $data['fecha_salida'] : null;
    $latitud = $data['latitud'] ?? 0;
    $longitud = $data['longitud'] ?? 0;
    $velocidad = $data['velocidad'] ?? 0;
    $foto = $data['foto_base64'] ?? null;
    $obs = $data['observaciones'] ?? '';

    $stmt->bind_param(
        "iissssddss",
        $vehiculo_id,
        $buque_id,
        $data['tipo'],
        $data['fecha_ingreso'],
        $fechaSalida,
        $latitud,
        $longitud,
        $velocidad,
        $foto,
        $obs
    );

    if ($stmt->execute()) {
        // 4. Actualizar estadísticas
        $fecha = date('Y-m-d');
        $mysqli->query("
            INSERT INTO estadisticas_diarias (fecha, vehiculos_dentro, total_movimientos)
            VALUES ('$fecha', 
                (SELECT COUNT(*) FROM movimientos WHERE fecha_salida IS NULL),
                (SELECT COUNT(*) FROM movimientos WHERE DATE(created_at) = '$fecha')
            )
            ON DUPLICATE KEY UPDATE
                vehiculos_dentro = VALUES(vehiculos_dentro),
                total_movimientos = VALUES(total_movimientos)
        ");

        // 5. Actualizar movimiento frecuente
        $mysqli->query("
            UPDATE estadisticas_diarias 
            SET movimiento_frecuente = (
                SELECT tipo_movimiento 
                FROM movimientos 
                WHERE DATE(created_at) = '$fecha' 
                GROUP BY tipo_movimiento 
                ORDER BY COUNT(*) DESC 
                LIMIT 1
            )
            WHERE fecha = '$fecha'
        ");

        echo json_encode(['success' => true, 'message' => 'Movimiento guardado']);
    } else {
        throw new Exception("Error al guardar: " . $stmt->error);
    }

    $mysqli->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
