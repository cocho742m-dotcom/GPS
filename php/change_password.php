<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/db_users.php';
require_login();

$user = $_SESSION['username'] ?? null;
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    if (!$current || !$new || !$confirm) {
        $error = 'Todos los campos son requeridos.';
    } elseif ($new !== $confirm) {
        $error = 'La nueva contraseña y la confirmación no coinciden.';
    } else {
        $stmt = $pdo->prepare('SELECT password FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$user]);
        $u = $stmt->fetch();
        if (!$u || !password_verify($current, $u['password'])) {
            $error = 'Contraseña actual incorrecta.';
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE username = ?');
            $stmt->execute([$hash, $user]);
            $msg = 'Contraseña cambiada correctamente.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Cambiar contraseña</title>
  <style>body{font-family:Arial;margin:20px} form{max-width:420px}</style>
</head>
<body>
  <p><a href="/WSS-GPS/php/FINALP.php">Volver</a> | <a href="/WSS-GPS/php/logout.php">Salir</a></p>
  <h2>Cambiar contraseña</h2>
  <?php if ($error): ?><p style="color:red"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
  <?php if ($msg): ?><p style="color:green"><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>
  <form method="post">
    <label>Contraseña actual<br><input name="current" type="password" required></label><br><br>
    <label>Nueva contraseña<br><input name="new" type="password" required></label><br><br>
    <label>Confirmar nueva<br><input name="confirm" type="password" required></label><br><br>
    <button type="submit">Cambiar contraseña</button>
  </form>
</body>
</html>
