<?php
require_once __DIR__ . '/db_users.php';
require_once __DIR__ . '/auth_check.php';
require_login();
require_admin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = ($_POST['role'] === 'admin') ? 'admin' : 'user';
    if (!$username || !$password) {
        $msg = 'Usuario y contraseña requeridos.';
    } else {
        // comprobar existencia
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $msg = 'El usuario ya existe.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password, role, created_at) VALUES (?, ?, ?, NOW())');
            $stmt->execute([$username, $hash, $role]);
            $msg = 'Usuario creado correctamente.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Crear usuario</title></head>
<body>
  <p><a href="/WSS-GPS/php/users_list.php">Volver a usuarios</a> | <a href="/WSS-GPS/php/logout.php">Cerrar sesión</a></p>
  <h2>Crear usuario (solo administrador)</h2>
  <?php if ($msg): ?><p><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>
  <form method="post">
    <label>Usuario<br><input name="username" required></label><br><br>
    <label>Contraseña<br><input name="password" type="password" required></label><br><br>
    <label>Rol
      <select name="role">
        <option value="user">Usuario</option>
        <option value="admin">Administrador</option>
      </select>
    </label><br><br>
    <button type="submit">Crear</button>
  </form>
</body>
</html>
