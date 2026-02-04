// db.js
const mysql = require('mysql2/promise');

// Configuración de la conexión
const pool = mysql.createPool({
    host: 'localhost',
    user: 'root',
    password: 'tu_contraseña', // Cambia esto por tu contraseña de MySQL
    database: 'wss_gps_tracking',
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0
});

// Función para probar la conexión
async function testConnection() {
    try {
        const connection = await pool.getConnection();
        console.log('Conexión exitosa a la base de datos');
        connection.release();
        return true;
    } catch (error) {
        console.error('Error al conectar a la base de datos:', error);
        return false;
    }
}

// Funciones de consulta comunes
const db = {
    // Autenticación
    async loginUser(email, password) {
        try {
            const [rows] = await pool.execute(
                'SELECT id, nombre, rol FROM usuarios WHERE email = ? AND password = SHA2(?, 256) AND activo = TRUE',
                [email, password]
            );
            return rows[0];
        } catch (error) {
            console.error('Error en login:', error);
            throw error;
        }
    },

    // Vehículos
    async actualizarUbicacion(placa, latitud, longitud) {
        try {
            await pool.execute(
                'UPDATE vehiculos SET ultima_latitud = ?, ultima_longitud = ?, ultimo_update = CURRENT_TIMESTAMP WHERE placa = ?',
                [latitud, longitud, placa]
            );
        } catch (error) {
            console.error('Error al actualizar ubicación:', error);
            throw error;
        }
    },

    // Alertas
    async crearAlerta(vehiculoId, tipo, descripcion, latitud, longitud) {
        try {
            const [result] = await pool.execute(
                'INSERT INTO alertas (vehiculo_id, tipo, descripcion, latitud, longitud) VALUES (?, ?, ?, ?, ?)',
                [vehiculoId, tipo, descripcion, latitud, longitud]
            );
            return result.insertId;
        } catch (error) {
            console.error('Error al crear alerta:', error);
            throw error;
        }
    },

    // Historial de tracking
    async registrarPosicion(vehiculoId, latitud, longitud, velocidad, direccion) {
        try {
            await pool.execute(
                'INSERT INTO tracking_historico (vehiculo_id, latitud, longitud, velocidad, direccion) VALUES (?, ?, ?, ?, ?)',
                [vehiculoId, latitud, longitud, velocidad, direccion]
            );
        } catch (error) {
            console.error('Error al registrar posición:', error);
            throw error;
        }
    }
};

module.exports = {
    pool,
    testConnection,
    db
};