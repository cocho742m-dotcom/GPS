<?php
// Wrapper que protege el acceso al contenido HTML original (FINALP.html)
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/db_users.php';
require_login();

$html = __DIR__ . '/FINALP.html';
if (!file_exists($html)) {
        echo "Archivo protegido no encontrado.";
        exit;
}

$role = $_SESSION['role'] ?? 'user';
// Si es administrador, mostramos UI mínima para gestionar products vía API (usa api_key almacenada en users)
if ($role === 'admin') {
        // obtener api_key del usuario actual
        $api_key = null;
        if (!empty($_SESSION['username'])) {
                $stmt = $pdo->prepare('SELECT api_key FROM users WHERE username = ? LIMIT 1');
                $stmt->execute([$_SESSION['username']]);
                $r = $stmt->fetch();
                if ($r) $api_key = $r['api_key'] ?? null;
        }
        ?>
        <!doctype html>
        <html lang="es">
        <head>
            <meta charset="utf-8">
            <title>FINALP - Área protegida</title>
            <style>body{font-family:Arial;margin:16px} table{border-collapse:collapse} td,th{border:1px solid #ccc;padding:6px}</style>
        </head>
        <body>
            <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?> (admin) | <a href="/WSS-GPS/php/logout.php">Salir</a></p>
            <h2>Contenido protegido (original)</h2>
            <div id="original-html">
                <?php echo file_get_contents($html); ?>
            </div>

                <h2>Opciones de Usuario</h2>
                    <p>
                        <a href="/WSS-GPS/php/change_password.php" class="button">Cambiar contraseña</a>
                    </p>
        </body>
        </html>
        <?php
        exit;
}

// Para usuarios estándar servir el HTML original sin UI de administración
readfile($html);
exit;
