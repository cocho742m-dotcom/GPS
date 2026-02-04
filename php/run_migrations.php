<?php
require_once __DIR__ . '/auth_check.php';
require_login();
require_admin();
require_once __DIR__ . '/db_config.php';

$conn = get_mysqli();
if (!$conn) {
  die('Error de conexión: ver `php/db_config.php`');
}

if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_token'];

$migDir = __DIR__ . '/migrations';
$files = glob($migDir . '/*.sql');
sort($files);

$results = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($csrf, $token)) {
        $results[] = ['file' => '', 'ok' => false, 'msg' => 'Token CSRF inválido'];
    } else {
        // Crear backup antes de ejecutar migraciones
        $backupDir = __DIR__ . '/migrations/backups';
        if (!is_dir($backupDir)) @mkdir($backupDir, 0755, true);
        $dumpFile = $backupDir . '/dump_' . date('Ymd_His') . '.sql';
        // Obtener credenciales desde db_config.php
        $dbUser = $db_user ?? 'root';
        $dbPass = $db_pass ?? '';
        $dbName = $db_name ?? 'wss_gps';
        $dumpEsc = escapeshellarg($dumpFile);
        $authPart = $dbPass !== '' ? ('-p' . escapeshellarg($dbPass)) : '';
        // Intentar ruta típica de XAMPP a mysqldump
        $mysqldumpBin = 'mysqldump';
        if (stripos(PHP_OS, 'WIN') === 0) {
          $possible = __DIR__ . '/../..';
          // ruta común: C:\xampp\mysql\bin\mysqldump.exe
          $default = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';
          if (file_exists($default)) $mysqldumpBin = $default;
          $cmd = escapeshellarg($mysqldumpBin) . ' -u ' . escapeshellarg($dbUser) . ' ' . $authPart . ' ' . escapeshellarg($dbName) . ' > ' . $dumpEsc;
          $cmd = 'cmd /c ' . $cmd;
        } else {
          $cmd = 'mysqldump -u ' . escapeshellarg($dbUser) . ' ' . $authPart . ' ' . escapeshellarg($dbName) . ' > ' . $dumpEsc;
        }
        exec($cmd, $outDump, $retDump);
        if ($retDump === 0) {
          // Intentar comprimir el dump con gzip usando funciones de PHP
          if (function_exists('gzencode')) {
              $content = @file_get_contents($dumpFile);
              if ($content !== false) {
                  $gzPath = $dumpFile . '.gz';
                  $gzData = gzencode($content, 9);
                  if ($gzData !== false && file_put_contents($gzPath, $gzData) !== false) {
                      @unlink($dumpFile);
                      $results[] = ['file' => basename($gzPath), 'ok' => true, 'msg' => 'Backup creado y comprimido: ' . $gzPath];
                  } else {
                      $results[] = ['file' => basename($dumpFile), 'ok' => true, 'msg' => 'Backup creado: ' . $dumpFile . ' (error al comprimir)'];
                  }
              } else {
                  $results[] = ['file' => basename($dumpFile), 'ok' => true, 'msg' => 'Backup creado: ' . $dumpFile . ' (imposible leer para comprimir)'];
              }
          } else {
              $results[] = ['file' => basename($dumpFile), 'ok' => true, 'msg' => 'Backup creado: ' . $dumpFile . ' (gzencode no disponible)'];
          }
        } else {
          $results[] = ['file' => 'backup', 'ok' => false, 'msg' => 'Error al crear backup (mysqldump). Comprueba PATH/credenciales. Comando: ' . $cmd];
        }

        foreach ($files as $f) {
            $name = basename($f);
            $sql = file_get_contents($f);
            if (trim($sql) === '') {
                $results[] = ['file' => $name, 'ok' => true, 'msg' => 'Archivo vacío, se omitió.'];
                continue;
            }
            // Ejecutar como multi_query para permitir varios statements
            if ($conn->multi_query($sql)) {
                // consumir todos los resultados
                do {
                    if ($res = $conn->store_result()) {
                        $res->free();
                    }
                } while ($conn->more_results() && $conn->next_result());

                $results[] = ['file' => $name, 'ok' => true, 'msg' => 'Migración ejecutada correctamente.'];
            } else {
                $results[] = ['file' => $name, 'ok' => false, 'msg' => 'Error SQL: ' . $conn->error];
            }
        }

        // Intentar añadir FOREIGN KEY si la tabla usuarios existe y la tabla asistencias existe
        $hasUsuarios = $conn->query("SHOW TABLES LIKE 'usuarios'");
        $hasAsis = $conn->query("SHOW TABLES LIKE 'asistencias'");
        if ($hasUsuarios && $hasUsuarios->num_rows > 0 && $hasAsis && $hasAsis->num_rows > 0) {
            // comprobar si ya existe FK
            $q = "SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'asistencias' AND CONSTRAINT_TYPE = 'FOREIGN KEY'";
            $res = $conn->query($q);
            if ($res && $res->num_rows === 0) {
                $alter = "ALTER TABLE `asistencias` ADD CONSTRAINT `fk_asistencias_usuarios` FOREIGN KEY (`user_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE ON UPDATE CASCADE";
                if ($conn->query($alter)) {
                    $results[] = ['file' => 'ALTER FK', 'ok' => true, 'msg' => 'Clave foránea `fk_asistencias_usuarios` añadida correctamente.'];
                } else {
                    $results[] = ['file' => 'ALTER FK', 'ok' => false, 'msg' => 'Error añadiendo FK: ' . $conn->error];
                }
            } else {
                $results[] = ['file' => 'ALTER FK', 'ok' => true, 'msg' => 'Ya existe una clave foránea en `asistencias` o no se requiere añadir.'];
            }
        }
    }
}

?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Runner de Migraciones - WSS</title>
  <style>body{font-family:Inter,Arial,sans-serif;background:#f7fafc;color:#0b1220;padding:18px} .card{background:#fff;border-radius:8px;padding:16px;box-shadow:0 6px 18px rgba(15,23,42,0.06);max-width:900px;margin:16px auto} pre{background:#0b1220;color:#e6f3f2;padding:12px;border-radius:6px;overflow:auto}</style>
</head>
<body>
  <div class="card">
    <h2>Runner de Migraciones</h2>
    <p>Archivos detectados en <code>php/migrations</code>:</p>
    <ul>
      <?php foreach ($files as $f) { echo '<li>' . htmlspecialchars(basename($f)) . '</li>'; } ?>
    </ul>
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
      <h3>Resultados</h3>
      <ul>
        <?php foreach ($results as $r) {
          $ok = $r['ok'] ? '✅' : '❌';
          echo '<li>' . $ok . ' <strong>' . htmlspecialchars($r['file']) . '</strong>: ' . htmlspecialchars($r['msg']) . '</li>';
        } ?>
      </ul>
      <p><a href="run_migrations.php">Volver</a></p>
    <?php else: ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
        <p>Ejecutar todas las migraciones listadas arriba en orden. Esto puede crear tablas y modificar el esquema.</p>
        <p><button type="submit">Ejecutar migraciones</button> <a href="admin_dashboard.php" style="margin-left:12px">Cancelar</a></p>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
