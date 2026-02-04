<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autenticado']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$conn = new mysqli('localhost', 'root', '', 'wss_gps');
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error de conexión']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // inbox: mensajes enviados al usuario o broadcast (recipient_id IS NULL)
    $stmt = $conn->prepare("SELECT m.id, m.sender_id, s.usuario AS sender_name, m.recipient_id, m.subject, m.body, m.read_at, m.created_at
        FROM messages m LEFT JOIN usuarios s ON m.sender_id = s.id
        WHERE (m.recipient_id = ? OR m.recipient_id IS NULL)
        ORDER BY m.created_at DESC");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $msgs = [];
    while ($r = $res->fetch_assoc()) $msgs[] = $r;
    echo json_encode(['success' => true, 'messages' => $msgs]);
    exit;
}

if ($method === 'POST') {
    // Crear mensaje: body and optional recipient_id and subject
    $data = json_decode(file_get_contents('php://input'), true);
    $recipient = isset($data['recipient_id']) ? $data['recipient_id'] : null;
    $subject = $data['subject'] ?? null;
    $body = $data['body'] ?? '';
    if (trim($body) === '') { http_response_code(422); echo json_encode(['success'=>false,'error'=>'Body requerido']); exit; }

    $stmt = $conn->prepare("INSERT INTO messages (sender_id, recipient_id, subject, body) VALUES (?, ?, ?, ?)");
    if ($recipient === null) $stmt->bind_param('isss', $user_id, $recipient, $subject, $body);
    else $stmt->bind_param('iiss', $user_id, $recipient, $subject, $body);
    // Note: bind_param types adjusted; using simple approach
    if ($stmt->execute()) {
        echo json_encode(['success'=>true,'id'=>$stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['success'=>false,'error'=>$stmt->error]);
    }
    exit;
}

http_response_code(405);
echo json_encode(['success'=>false,'error'=>'Método no permitido']);
