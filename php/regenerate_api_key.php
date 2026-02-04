<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/db_users.php';
require_login();
require_admin();

$username = $_SESSION['username'] ?? null;
if (!$username) {
    echo "Usuario no identificado.";
    exit;
}

// Generar nueva clave
$new = bin2hex(random_bytes(20));
$stmt = $pdo->prepare('UPDATE users SET api_key = ? WHERE username = ?');
$stmt->execute([$new, $username]);

// Mostrar la nueva clave y cerrar sesión
session_start();
// mostramos la página con la clave y luego destruimos la sesión
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Nueva API Key</title><style>body{font-family:Arial;margin:20px} .key{font-family:monospace;background:#f4f4f4;padding:8px;border-radius:4px}</style></head>
<body>
  <h2>API key regenerada</h2>
  <p>Se ha generado una nueva API key para <strong><?php echo htmlspecialchars($username); ?></strong>. Se cerrará la sesión por seguridad.</p>
  <p class="key"><?php echo htmlspecialchars($new); ?></p>
  <p>Guarda esta clave en un lugar seguro. Después de cerrar sesión debes volver a iniciar sesión.</p>
  <p><a href="/WSS-GPS/php/login.php">Ir a login</a></p>
<?php
// destruir sesión (logout forzado)
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}
session_destroy();
?>
</body>
</html>
