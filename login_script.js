// Función para manejar el inicio de sesión
function handleLogin(event) {
    event.preventDefault();
    
    // Obtener los valores del formulario
    const usuario = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    
    // Validación básica
    if (!usuario || !password) {
        mostrarError('Por favor completa todos los campos');
        return;
    }

    // Aquí conectaremos con la base de datos más adelante
    // Por ahora, usamos localStorage para pruebas
    if (usuario === 'admin' && password === 'admin123') {
        const userData = {
            id: 1,
            usuario: usuario,
            rol: 'admin'
        };
        
        // Guardar datos del usuario
        localStorage.setItem('currentUser', JSON.stringify(userData));
        
        // Mostrar mensaje de éxito
        mostrarExito('¡Inicio de sesión exitoso!');
        
        // Redirigir después de un breve delay
        setTimeout(() => {
            window.location.href = 'code.html';
        }, 1000);
    } else {
        mostrarError('Usuario o contraseña incorrectos');
    }
}

// Función para mostrar mensajes de error
function mostrarError(mensaje) {
    const errorMsg = document.getElementById('error-msg');
    const successMsg = document.getElementById('success-msg');
    
    errorMsg.textContent = mensaje;
    errorMsg.style.display = 'block';
    successMsg.style.display = 'none';
}

// Función para mostrar mensajes de éxito
function mostrarExito(mensaje) {
    const errorMsg = document.getElementById('error-msg');
    const successMsg = document.getElementById('success-msg');
    
    successMsg.textContent = mensaje;
    successMsg.style.display = 'block';
    errorMsg.style.display = 'none';
}

// Agregar el event listener cuando el documento esté listo
document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    // Verificar si ya hay una sesión activa
    const sessionUser = localStorage.getItem('currentUser');
    if (sessionUser) {
        window.location.href = 'code.html';
    }
});