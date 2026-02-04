<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autenticado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$recipient = isset($data['recipient_id']) && $data['recipient_id'] !== '' ? (int)$data['recipient_id'] : null;
$body = trim($data['body'] ?? '');
$subject = trim($data['subject'] ?? '');

if ($body === '') {
    http_response_code(422);
    echo json_encode(['success'=>false,'error'=>'Mensaje vacío']);
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'wss_gps');
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error de conexión']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO messages (sender_id, recipient_id, subject, body) VALUES (?, ?, ?, ?)");
$stmt->bind_param('iiss', $_SESSION['user_id'], $recipient, $subject, $body);
if ($stmt->execute()) {
    echo json_encode(['success'=>true,'id'=>$stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>$stmt->error]);
}
$stmt->close();
$conn->close();
?>