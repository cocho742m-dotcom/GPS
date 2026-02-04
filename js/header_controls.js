/* Agregar este código CSS dentro de tu <style> existente */
.header-controls {
    position: absolute;
    top: 20px;
    right: 20px;
    display: flex;
    gap: 10px;
}

.header-btn {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    color: white;
    transition: background-color 0.3s;
}

.admin-btn {
    background-color: #17a2b8;
}

.admin-btn:hover {
    background-color: #138496;
}

.logout-btn {
    background-color: #dc3545;
}

.logout-btn:hover {
    background-color: #c82333;
}

/* Agregar este código justo después de tu <body> */
<div class="header-controls">
    <button onclick="window.open('admin_usuarios.html', '_blank')" class="header-btn admin-btn" id="btnAdmin" style="display: none;">
        Administrar Usuarios
    </button>
    <button onclick="cerrarSesion()" class="header-btn logout-btn">
        Cerrar Sesión
    </button>
</div>

/* Agregar estas funciones JavaScript al final de tu archivo */
async function verificarRol() {
    try {
        const response = await fetch('php/verificar_rol.php');
        const data = await response.json();
        if (data.success && data.role === 'admin') {
            document.getElementById('btnAdmin').style.display = 'block';
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

async function cerrarSesion() {
    if (confirm('¿Estás seguro que deseas cerrar sesión?')) {
        try {
            const response = await fetch('php/logout.php');
            const data = await response.json();
            if (data.success) {
                window.location.href = 'login.php';
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }
}

// Agregar esta línea al inicio de tu código JavaScript
document.addEventListener('DOMContentLoaded', verificarRol);