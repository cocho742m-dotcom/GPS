<?php
require_once __DIR__ . '/db_users.php';
require_once __DIR__ . '/auth_check.php';
require_login();

// Solo admin puede ver gestión; usuarios estándar verán interfaz limitada
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

// Manejar eliminación (solo admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isAdmin) {
    if (isset($_POST['delete']) && is_numeric($_POST['delete'])) {
        $id = (int)$_POST['delete'];
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
    }
}

$stmt = $pdo->query('SELECT id, username, role, created_at FROM users ORDER BY id ASC');
$users = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Usuarios</title></head>
<body>
  <p>Sesión: <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?> (<a href="/WSS-GPS/php/logout.php">Salir</a>)</p>
  <h2>Usuarios del sistema</h2>
  <?php if ($isAdmin): ?>
    <p><a href="/WSS-GPS/php/register_user.php">Crear nuevo usuario</a></p>
  <?php endif; ?>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Usuario</th><th>Rol</th><th>Creado</th><?php if($isAdmin) echo '<th>Acciones</th>'; ?></tr>
    <?php foreach($users as $u): ?>
      <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo htmlspecialchars($u['username']); ?></td>
        <td><?php echo htmlspecialchars($u['role']); ?></td>
        <td><?php echo htmlspecialchars($u['created_at']); ?></td>
        <?php if($isAdmin): ?>
        <td>
          <?php if($u['username'] !== ($_SESSION['username'] ?? '')): ?>
            <form method="post" style="display:inline" onsubmit="return confirm('Eliminar usuario?');">
              <input type="hidden" name="delete" value="<?php echo $u['id']; ?>">
              <button type="submit">Eliminar</button>
            </form>
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
        <?php endif; ?>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
