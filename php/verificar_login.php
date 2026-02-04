<?php
session_start();
header('Content-Type: application/json');

// Verificar método de solicitud
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

// Obtener y decodificar los datos JSON
$data = json_decode(file_get_contents('php://input'), true);

// Validar que se recibieron los datos
if (!isset($data['username']) || !isset($data['password'])) {
    echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
    exit;
}

$username = $data['username'];
$password = $data['password'];

try {
    // Conectar a la base de datos
    $conn = new mysqli('localhost', 'root', '', 'wss_registro');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión a la base de datos");
    }

    // Buscar usuario - Comparación directa
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['usuario'];
        $_SESSION['role'] = $user['rol'];
        
        echo json_encode([
            'success' => true,
            'user' => [
                'username' => $user['usuario'],
                'role' => $user['rol']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Usuario o contraseña incorrectos'
        ]);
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