<?php
try {
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    // Limpiar tabla de usuarios
    $conn->query("TRUNCATE TABLE usuarios");

    // Crear usuario admin con contraseña conocida
    $username = 'admin';
    $password = 'admin123';
    
    $stmt = $conn->prepare("INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, 'admin')");
    $stmt->bind_param("ss", $username, $password);
    
    if ($stmt->execute()) {
        echo "Usuario creado exitosamente.<br>";
        echo "Usuario: admin<br>";
        echo "Contraseña: admin123<br>";
    } else {
        throw new Exception("Error al crear usuario");
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>