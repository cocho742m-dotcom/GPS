// Configuración de la base de datos y la aplicación
const config = {
    db: {
        host: 'localhost',
        user: 'root',
        password: '',         // XAMPP usa contraseña vacía por defecto
        database: 'wss_gps'
    },
    jwt_secret: 'wss_gps_secret_key'  // Clave para generar tokens JWT
};

module.exports = config;