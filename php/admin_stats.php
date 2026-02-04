<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/db_config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

$conn = get_mysqli();
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error de conexión (ver php/db_config.php)']);
    exit;
}

// Empleados activos (count usuarios)
$res = $conn->query("SELECT COUNT(*) AS cnt FROM usuarios");
$emp = $res->fetch_assoc()['cnt'] ?? 0;

// Registros hoy
$today = date('Y-m-d');
$res = $conn->query("SELECT COUNT(*) AS cnt FROM asistencias WHERE DATE(timestamp) = '$today'");
$regToday = $res->fetch_assoc()['cnt'] ?? 0;

// Último registro
$res = $conn->query("SELECT timestamp FROM asistencias ORDER BY timestamp DESC LIMIT 1");
$last = $res->fetch_assoc();
$lastTime = $last ? $last['timestamp'] : null;

// Tendencia semanal: últimos 7 días conteo in/out
$trend = ['labels'=>[], 'ingresos'=>[], 'salidas'=>[]];
for ($i=6; $i>=0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $trend['labels'][] = date('D', strtotime($d));
    $r1 = $conn->query("SELECT COUNT(*) AS c FROM asistencias WHERE DATE(timestamp) = '$d' AND tipo = 'in'")->fetch_assoc()['c'] ?? 0;
    $r2 = $conn->query("SELECT COUNT(*) AS c FROM asistencias WHERE DATE(timestamp) = '$d' AND tipo = 'out'")->fetch_assoc()['c'] ?? 0;
    $trend['ingresos'][] = (int)$r1;
    $trend['salidas'][] = (int)$r2;
}

echo json_encode([ 'success'=>true, 'empleados_activos'=>(int)$emp, 'registros_hoy'=>(int)$regToday, 'ultimo_registro'=>$lastTime, 'trend'=>$trend ]);

$conn->close();

?>