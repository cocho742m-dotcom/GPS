const mysql = require('mysql');
const config = require('../config');

const connection = mysql.createConnection(config.database);

function handleDisconnect() {
    connection.connect((err) => {
        if (err) {
            console.error('Error conectando a la base de datos:', err);
            setTimeout(handleDisconnect, 2000); // Intentar reconectar cada 2 segundos
            return;
        }
        console.log('Conexión exitosa a MySQL');
    });

    connection.on('error', (err) => {
        console.error('Error de base de datos:', err);
        if (err.code === 'PROTOCOL_CONNECTION_LOST') {
            handleDisconnect(); // Reconectar si se pierde la conexión
        } else {
            throw err;
        }
    });
}

handleDisconnect();

// Funciones de la base de datos
const db = {
    // Login de usuario
    loginUser: (usuario, password) => {
        return new Promise((resolve, reject) => {
            connection.query(
                'SELECT * FROM usuarios WHERE usuario = ? AND password = ?',
                [usuario, password],
                (error, results) => {
                    if (error) reject(error);
                    resolve(results[0]);
                }
            );
        });
    },

    // Registrar nueva ubicación de vehículo
    actualizarUbicacion: (placa, latitud, longitud) => {
        return new Promise((resolve, reject) => {
            connection.query(
                'UPDATE vehiculos SET ultima_latitud = ?, ultima_longitud = ?, ultimo_update = NOW() WHERE placa = ?',
                [latitud, longitud, placa],
                (error, results) => {
                    if (error) reject(error);
                    resolve(results);
                }
            );
        });
    },

    // Registrar nueva alerta
    crearAlerta: (vehiculoId, tipo, descripcion, latitud, longitud) => {
        return new Promise((resolve, reject) => {
            connection.query(
                'INSERT INTO alertas (vehiculo_id, tipo, descripcion, latitud, longitud) VALUES (?, ?, ?, ?, ?)',
                [vehiculoId, tipo, descripcion, latitud, longitud],
                (error, results) => {
                    if (error) reject(error);
                    resolve(results);
                }
            );
        });
    }
};

module.exports = db;