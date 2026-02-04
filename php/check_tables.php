<?php
header('Content-Type: application/json');

try {
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    $tables = array();
    $result = $conn->query("SHOW TABLES");
    
    while ($row = $result->fetch_array()) {
        $tableName = $row[0];
        // Obtener estructura de la tabla
        $structure = array();
        $columns = $conn->query("SHOW COLUMNS FROM $tableName");
        while ($col = $columns->fetch_assoc()) {
            $structure[] = $col;
        }
        
        // Obtener número de registros
        $count = $conn->query("SELECT COUNT(*) as count FROM $tableName")->fetch_assoc()['count'];
        
        $tables[$tableName] = [
            'structure' => $structure,
            'record_count' => $count
        ];
    }
    
    echo json_encode([
        'success' => true,
        'tables' => $tables
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>