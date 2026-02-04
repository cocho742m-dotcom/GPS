// Agregar este script al final de tu archivo login.html, justo antes de </body>
<script src="database.js"></script>
<script>
    document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const usuario = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        
        try {
            const user = await db.loginUser(usuario, password);
            if (user) {
                // Login exitoso
                localStorage.setItem('currentUser', JSON.stringify(user));
                window.location.href = 'code.html';
            } else {
                // Login fallido
                document.getElementById('error-msg').textContent = 'Usuario o contraseña incorrectos';
                document.getElementById('error-msg').style.display = 'block';
            }
        } catch (error) {
            console.error('Error en login:', error);
            document.getElementById('error-msg').textContent = 'Error al intentar iniciar sesión';
            document.getElementById('error-msg').style.display = 'block';
        }
    });
</script>