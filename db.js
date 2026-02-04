// db.js
const mysql = require('mysql2/promise');
const config = require('./config');

const pool = mysql.createPool(config.database);

const db = {
    // Autenticación
    async loginUser(usuario, password) {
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

    // Vehículos
    async obtenerVehiculos() {
        try {
            const [rows] = await pool.execute('SELECT * FROM vehiculos WHERE estado = "activo"');
            return rows;
        } catch (error) {
            console.error('Error al obtener vehículos:', error);
            throw error;
        }
    },

    // Actualizar ubicación
    async actualizarUbicacion(placa, latitud, longitud, velocidad = 0) {
        try {
            await pool.execute(
                `UPDATE vehiculos 
                 SET ultima_latitud = ?, ultima_longitud = ?, ultimo_update = CURRENT_TIMESTAMP 
                 WHERE placa = ?`,
                [latitud, longitud, placa]
            );

            // Registrar en historial
            await pool.execute(
                `INSERT INTO tracking_historico (vehiculo_id, latitud, longitud, velocidad) 
                 SELECT id, ?, ?, ? FROM vehiculos WHERE placa = ?`,
                [latitud, longitud, velocidad, placa]
            );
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
    }
};

module.exports = db;