const mysql = require('mysql2/promise');
const config = require('./config');

// Crear pool de conexiones
const pool = mysql.createPool(config.db);

// Funciones de base de datos
const db = {
    // Autenticación de usuario
    async login(usuario, password) {
        try {
            const [rows] = await pool.execute(
                'SELECT id, usuario, rol, nombre_completo FROM usuarios WHERE usuario = ? AND password = SHA2(?, 256)',
                [usuario, password]
            );
            return rows[0];
        } catch (error) {
            console.error('Error en login:', error);
            throw error;
        }
    },

    // Obtener todos los vehículos activos
    async getVehiculos() {
        try {
            const [rows] = await pool.execute(
                'SELECT * FROM vehiculos WHERE estado = "activo"'
            );
            return rows;
        } catch (error) {
            console.error('Error al obtener vehículos:', error);
            throw error;
        }
    },

    // Actualizar ubicación de vehículo
    async actualizarUbicacion(placa, latitud, longitud, velocidad = 0) {
        try {
            // Actualizar última ubicación
            await pool.execute(
                `UPDATE vehiculos 
                 SET ultima_latitud = ?, ultima_longitud = ?, ultimo_update = CURRENT_TIMESTAMP 
                 WHERE placa = ?`,
                [latitud, longitud, placa]
            );

            // Registrar en historial
            const [vehiculo] = await pool.execute('SELECT id FROM vehiculos WHERE placa = ?', [placa]);
            if (vehiculo.length > 0) {
                await pool.execute(
                    `INSERT INTO tracking_historico (vehiculo_id, latitud, longitud, velocidad) 
                     VALUES (?, ?, ?, ?)`,
                    [vehiculo[0].id, latitud, longitud, velocidad]
                );
            }
        } catch (error) {
            console.error('Error al actualizar ubicación:', error);
            throw error;
        }
    },

    // Registrar alerta
    async registrarAlerta(vehiculoId, tipo, descripcion, latitud, longitud) {
        try {
            const [result] = await pool.execute(
                'INSERT INTO alertas (vehiculo_id, tipo, descripcion, latitud, longitud) VALUES (?, ?, ?, ?, ?)',
                [vehiculoId, tipo, descripcion, latitud, longitud]
            );
            return result.insertId;
        } catch (error) {
            console.error('Error al registrar alerta:', error);
            throw error;
        }
    },

    // Obtener alertas activas
    async getAlertas() {
        try {
            const [rows] = await pool.execute(
                `SELECT a.*, v.placa, v.conductor 
                 FROM alertas a 
                 JOIN vehiculos v ON a.vehiculo_id = v.id 
                 WHERE a.estado = 'activa' 
                 ORDER BY a.fecha DESC`
            );
            return rows;
        } catch (error) {
            console.error('Error al obtener alertas:', error);
            throw error;
        }
    }
};

module.exports = db;