// login.js
const { db } = require('./db');

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('login-form');
    const errorMsg = document.getElementById('error-msg');
    const successMsg = document.getElementById('success-msg');

    // Redireccionar si ya hay sesión activa
    const sessionUser = localStorage.getItem('currentUser');
    if (sessionUser) {
        window.location.href = 'code.html';
    }

    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;

        try {
            const user = await db.loginUser(username, password);
            
            if (user) {
                // Usuario autenticado correctamente
                localStorage.setItem('currentUser', JSON.stringify(user));
                successMsg.textContent = '¡Inicio de sesión exitoso!';
                successMsg.style.display = 'block';
                errorMsg.style.display = 'none';
                
                // Redirigir después de un breve delay
                setTimeout(() => {
                    window.location.href = 'code.html';
                }, 1000);
            } else {
                // Credenciales inválidas
                errorMsg.textContent = 'Usuario o contraseña incorrectos';
                errorMsg.style.display = 'block';
                successMsg.style.display = 'none';
            }
        } catch (error) {
            console.error('Error durante el login:', error);
            errorMsg.textContent = 'Error al intentar iniciar sesión. Por favor, intenta de nuevo.';
            errorMsg.style.display = 'block';
            successMsg.style.display = 'none';
        }
    });
});