<?php
session_start();
header('Content-Type: application/json');

try {
    // Requerir que el usuario esté autenticado por sesión
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'No autenticado. Inicie sesión.']);
        exit;
    }

    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    if ($conn->connect_error) {
        throw new Exception('Error de conexión: ' . $conn->connect_error);
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) $data = [];

    // Usamos el user_id de la sesión para mayor seguridad
    $user_id = (int)$_SESSION['user_id'];
    $tipo = isset($data['tipo']) && in_array($data['tipo'], ['in','out']) ? $data['tipo'] : null;
    $photo_b64 = isset($data['photo_base64']) ? $data['photo_base64'] : null;
    $lat = isset($data['lat']) ? $data['lat'] : null;
    $lng = isset($data['lng']) ? $data['lng'] : null;
    $device_info = isset($data['device_info']) ? $conn->real_escape_string($data['device_info']) : null;
    $observacion = isset($data['obs']) ? $conn->real_escape_string($data['obs']) : null;

    if (!$user_id || !$tipo) {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => 'Faltan parámetros (sesión inválida o tipo)']);
        exit;
    }

    // Verificar que exista el usuario en la tabla 'usuarios'
    $res = $conn->query("SELECT id FROM usuarios WHERE id = $user_id");
    if (!$res || $res->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
        exit;
    }

    // Guardar foto si viene
    $photo_path = null;
    if ($photo_b64) {
        // Esperamos data URL o base64 puro
        if (preg_match('/^data:(image\/\w+);base64,/', $photo_b64, $type)) {
            $photo_b64 = substr($photo_b64, strpos($photo_b64, ',') + 1);
            $ext = explode('/', $type[1])[1];
        } else {
            // asumimos jpeg por defecto
            $ext = 'jpg';
        }
        $photo_b64 = str_replace(' ', '+', $photo_b64);
        $decoded = base64_decode($photo_b64);
        if ($decoded === false) {
            throw new Exception('Foto base64 inválida');
        }

        // Validación: tamaño máximo 5 MB
        $maxBytes = 5 * 1024 * 1024;
        if (strlen($decoded) > $maxBytes) {
            http_response_code(413);
            echo json_encode(['success' => false, 'error' => 'Archivo demasiado grande (máx 5 MB)']);
            exit;
        }

        // Validación: tipo real de imagen usando getimagesizefromstring
        $imgInfo = @getimagesizefromstring($decoded);
        if ($imgInfo === false) {
            throw new Exception('El archivo no es una imagen válida');
        }
        $mime = $imgInfo['mime'];
        if (!in_array($mime, ['image/jpeg','image/png'])) {
            http_response_code(415);
            echo json_encode(['success' => false, 'error' => 'Tipo de imagen no soportado (solo JPEG/PNG)']);
            exit;
        }

        // Guardar siempre en la carpeta central php/images/attendance/{user_id}
        $dir = __DIR__ . '/../images/attendance/' . $user_id;
        if (!file_exists($dir)) mkdir($dir, 0755, true);
        $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(6));
        $ext = ($mime === 'image/png') ? 'png' : 'jpg';
        $filePath = $dir . '/' . $filename . '.' . $ext;
        if (file_put_contents($filePath, $decoded) === false) {
            throw new Exception('Error guardando la foto');
        }
        // Ruta relativa para guardar en BD (desde php root)
        $photo_path = 'images/attendance/' . $user_id . '/' . $filename . '.' . $ext;

        // Crear thumbnail (320px ancho) si GD está disponible
        if (function_exists('imagecreatefromstring') && function_exists('imagescale')) {
            $srcImg = @imagecreatefromstring($decoded);
            if ($srcImg !== false) {
                $thumb = imagescale($srcImg, 320);
                if ($thumb !== false) {
                    $thumbPath = $dir . '/' . $filename . '_thumb.jpg';
                    // guardar como jpg
                    imagejpeg($thumb, $thumbPath, 75);
                    imagedestroy($thumb);
                }
                imagedestroy($srcImg);
            }
        }
    }

    // Insertar registro de asistencia (incluye observacion)
    $stmt = $conn->prepare("INSERT INTO asistencias (user_id, tipo, timestamp, photo_path, lat, lng, device_info, observacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $now = date('Y-m-d H:i:s');
    // types: i user_id, s tipo, s timestamp, s photo_path, d lat, d lng, s device_info, s observacion
    $lat_val = ($lat === null || $lat === '') ? null : (float)$lat;
    $lng_val = ($lng === null || $lng === '') ? null : (float)$lng;
    $device_val = $device_info;
    $obs_val = $observacion;

    $stmt->bind_param('isssddss', $user_id, $tipo, $now, $photo_path, $lat_val, $lng_val, $device_val, $obs_val);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Asistencia registrada', 'id' => $stmt->insert_id]);
    } else {
        throw new Exception('Error al insertar asistencia: ' . $stmt->error);
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
