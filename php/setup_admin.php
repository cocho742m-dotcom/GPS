<?php
try {
    // Conectar a la base de datos
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    // Crear o actualizar el usuario admin
    $password = 'admin'; // Contraseña simple para pruebas
    
    // Verificar si el usuario admin existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = 'admin'");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Actualizar contraseña del usuario admin
        $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE usuario = 'admin'");
        $stmt->bind_param("s", $password);
        $stmt->execute();
    } else {
        // Crear nuevo usuario admin
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, password, rol) VALUES ('admin', ?, 'administrador')");
        $stmt->bind_param("s", $password);
        $stmt->execute();
    }

    echo "Usuario admin creado/actualizado correctamente";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>