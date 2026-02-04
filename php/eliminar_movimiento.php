<?php
require_once 'db_config.php';
header('Content-Type: application/json');

try {
    $mysqli = get_mysqli();
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? null;

    if (!$id) {
        throw new Exception("ID no proporcionado");
    }

    // Eliminar movimiento
    $stmt = $mysqli->prepare("DELETE FROM movimientos WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Actualizar estadísticas
        $fecha = date('Y-m-d');
        $mysqli->query("
            UPDATE estadisticas_diarias 
            SET 
                vehiculos_dentro = (SELECT COUNT(*) FROM movimientos WHERE fecha_salida IS NULL),
                total_movimientos = (SELECT COUNT(*) FROM movimientos WHERE DATE(created_at) = '$fecha'),
                movimiento_frecuente = (
                    SELECT tipo_movimiento 
                    FROM movimientos 
                    WHERE DATE(created_at) = '$fecha' 
                    GROUP BY tipo_movimiento 
                    ORDER BY COUNT(*) DESC 
                    LIMIT 1
                )
            WHERE fecha = '$fecha'
        ");

        echo json_encode(['success' => true, 'message' => 'Registro eliminado correctamente']);
    } else {
        throw new Exception("Error al eliminar");
    }

    $stmt->close();
    $mysqli->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
