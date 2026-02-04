<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db_config.php';

try {
    $conn = get_mysqli();
    
    if (!$conn) {
        throw new Exception("Connection failed: Unable to connect to database.");
    }
    
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>