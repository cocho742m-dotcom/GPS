<?php
try {
    $conn = new mysqli('localhost', 'root', '', 'wss_gps');
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }

    // Tabla de vehículos
    $conn->query("CREATE TABLE IF NOT EXISTS vehiculos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        placa VARCHAR(20) UNIQUE NOT NULL,
        tipo VARCHAR(50),
        estado ENUM('activo', 'inactivo') DEFAULT 'activo',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Tabla de buques
    $conn->query("CREATE TABLE IF NOT EXISTS buques (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        estado ENUM('activo', 'inactivo') DEFAULT 'activo',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Tabla de movimientos
    $conn->query("CREATE TABLE IF NOT EXISTS movimientos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        vehiculo_id INT,
        buque_id INT,
        tipo_movimiento VARCHAR(100) NOT NULL,
        fecha_ingreso DATETIME NOT NULL,
        fecha_salida DATETIME,
        latitud DECIMAL(10,8),
        longitud DECIMAL(11,8),
        velocidad DECIMAL(6,2),
        foto_base64 LONGTEXT,
        observaciones TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (vehiculo_id) REFERENCES vehiculos(id),
        FOREIGN KEY (buque_id) REFERENCES buques(id)
    )");

    // Tabla de estadísticas diarias
    $conn->query("CREATE TABLE IF NOT EXISTS estadisticas_diarias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fecha DATE NOT NULL,
        vehiculos_dentro INT DEFAULT 0,
        total_movimientos INT DEFAULT 0,
        movimiento_frecuente VARCHAR(100),
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_fecha (fecha)
    )");

    echo "Tablas creadas exitosamente";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>