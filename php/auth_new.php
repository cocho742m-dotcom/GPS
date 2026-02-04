<?php
session_start();
header('Content-Type: application/json');

function writeLog($message) {
    $logFile = __DIR__ . '/auth.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

try {
    // Verificar método
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    // Obtener datos
    $input = file_get_contents('php://input');
    writeLog("Datos recibidos: " . $input);
    
    $data = json_decode($input, true);
    if (!$data) {
        throw new Exception('Error al decodificar JSON');
    }

    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($username) || empty($password)) {
        throw new Exception('Usuario y contraseña son requeridos');
    }

    // Conectar a BD
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    // Consulta preparada
    $query = "SELECT * FROM usuarios WHERE usuario = ?";
    writeLog("Buscando usuario: $username");
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Error en la consulta: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        writeLog("Usuario no encontrado: $username");
        throw new Exception('Usuario no encontrado');
    }

    writeLog("Usuario encontrado, verificando contraseña");
    
    // Comparar contraseña directamente por ahora
    if ($password === $user['password']) {
        writeLog("Contraseña correcta");
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['usuario'];
        $_SESSION['role'] = $user['rol'];

        echo json_encode([
            'success' => true,
            'message' => 'Login exitoso',
            'user' => [
                'id' => $user['id'],
                'username' => $user['usuario'],
                'role' => $user['rol']
            ]
        ]);
    } else {
        writeLog("Contraseña incorrecta para usuario: $username");
        throw new Exception('Contraseña incorrecta');
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    writeLog("Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>