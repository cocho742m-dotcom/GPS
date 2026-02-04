const db = require('./database');

// Función para manejar el inicio de sesión
async function handleLogin(event) {
    event.preventDefault();
    
    const usuario = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    
    try {
        const user = await db.login(usuario, password);
        
        if (user) {
            // Login exitoso
            localStorage.setItem('currentUser', JSON.stringify(user));
            mostrarExito('¡Inicio de sesión exitoso!');
            
            // Redirigir después de 1 segundo
            setTimeout(() => {
                window.location.href = 'code.html';
            }, 1000);
        } else {
            // Login fallido
            mostrarError('Usuario o contraseña incorrectos');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error al intentar iniciar sesión');
    }
}

// Función para mostrar mensajes de error
function mostrarError(mensaje) {
    const errorMsg = document.getElementById('error-msg');
    errorMsg.textContent = mensaje;
    errorMsg.style.display = 'block';
    document.getElementById('success-msg').style.display = 'none';
}

// Función para mostrar mensajes de éxito
function mostrarExito(mensaje) {
    const successMsg = document.getElementById('success-msg');
    successMsg.textContent = mensaje;
    successMsg.style.display = 'block';
    document.getElementById('error-msg').style.display = 'none';
}

// Inicialización
document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    // Verificar sesión activa
    const sessionUser = localStorage.getItem('currentUser');
    if (sessionUser) {
        window.location.href = 'code.html';
    }
});