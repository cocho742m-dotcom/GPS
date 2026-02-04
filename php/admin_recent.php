<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'wss_gps');
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error de conexión']);
    exit;
}

$res = $conn->query("SELECT a.id,a.user_id,a.tipo,a.timestamp,a.photo_path,a.observacion,u.usuario FROM asistencias a LEFT JOIN usuarios u ON a.user_id = u.id ORDER BY a.timestamp DESC LIMIT 8");
$list = [];
while($row = $res->fetch_assoc()) {
    $list[] = $row;
}

echo json_encode(['success'=>true,'recent'=>$list]);
$conn->close();
?>