<?php
require_once __DIR__ . '/auth_check.php';
require_login();
require_admin();
require_once __DIR__ . '/db_config.php';

$conn = get_mysqli();
if (!$conn) {
  die('Error de conexión a la base de datos. Verifica `php/db_config.php`.');
}
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

// Comprobar que la tabla `asistencias` exista antes de ejecutar consultas pesadas
$check = $conn->query("SHOW TABLES LIKE 'asistencias'");
if (!($check && $check->num_rows > 0)) {
  echo '<!doctype html><html><head><meta charset="utf-8"><title>Tabla faltante</title>';
  echo '<meta name="viewport" content="width=device-width,initial-scale=1"></head><body style="font-family:Arial,Helvetica,sans-serif;background:#fff;color:#111;padding:24px;">';
  echo '<h2>La tabla <code>asistencias</code> no existe en la base de datos <code>wss_gps</code>.</h2>';
  echo '<p>He creado un archivo de migración en <code>php/migrations/001_create_asistencias.sql</code>.</p>';
  echo '<p>Para aplicar la migración desde  ejecuta (ajusta usuario/contraseña si corresponde):</p>';
  echo '<pre style="background:#f6f8fa;padding:12px;border-radius:6px;">mysql -u root wss_gps &lt; "C:\\xampp\\htdocs\\WSS-GPS\\php\\migrations\\001_create_asistencias.sql"</pre>';
  echo '<p>O importa el archivo desde <strong>phpMyAdmin</strong>. Después vuelve a esta página.</p>';
  echo '<p><a href="index.php">Volver al inicio</a></p>';
  echo '</body></html>';
  exit;
}

// Rango por defecto: últimos 7 días
$from = $_GET['from'] ?? date('Y-m-d', strtotime('-7 days'));
$to = $_GET['to'] ?? date('Y-m-d');

$sql = "SELECT u.id, u.usuario, 
    (SELECT COUNT(DISTINCT DATE(timestamp)) FROM asistencias a WHERE a.user_id = u.id AND DATE(a.timestamp) BETWEEN '$from' AND '$to') AS dias_trabajados,
    (SELECT COUNT(*) FROM asistencias a WHERE a.user_id = u.id AND DATE(a.timestamp) BETWEEN '$from' AND '$to') AS total_marcas,
    (SELECT SEC_TO_TIME(SUM( GREATEST(0, TIMESTAMPDIFF(SECOND, MIN(CASE WHEN a.tipo='in' THEN a.timestamp END), MAX(CASE WHEN a.tipo='out' THEN a.timestamp END)) ) ) )
        FROM asistencias a WHERE a.user_id = u.id AND DATE(a.timestamp) BETWEEN '$from' AND '$to') AS horas_aprox
    FROM usuarios u ORDER BY u.usuario";

$res = $conn->query($sql);

?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel Admin - WSS</title>
  <link rel="icon" href="images/wss-gps-logo.png">
  <style>
    :root{--bg:#0b1620;--card:#0f2430;--muted:#8fa3a3;--accent:#06d6a0}
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,system-ui,Arial,sans-serif;background:var(--bg);color:#e6f3f2}
    header{background:#0a1a22;padding:18px 28px;display:flex;align-items:center;gap:18px}
    header img{height:44px}
    .container{padding:24px;max-width:1200px;margin:0 auto}
    .title{font-size:28px;margin-bottom:12px}
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:18px}
    .card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));padding:18px;border-radius:12px}
    .card h4{margin:0;color:var(--muted);font-weight:600}
    .card .value{font-size:28px;margin-top:8px;font-weight:800}
    .layout{display:grid;grid-template-columns:2fr 1fr;gap:18px}
    .panel{background:var(--card);padding:18px;border-radius:12px;height:100%}
    .recent-item{display:flex;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid rgba(255,255,255,0.02)}
    .avatar{width:56px;height:56px;border-radius:50%;background:#09242c;overflow:hidden}
    .avatar img{width:100%;height:100%;object-fit:cover}
    .meta{flex:1}
    .meta b{display:block}
    .trend{height:160px}
    .shortcut-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:18px}
    .shortcut{background:linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.02));padding:18px;border-radius:12px;text-align:center}
    button.primary{background:var(--accent);border:none;color:#03221b;padding:10px 14px;border-radius:9px;cursor:pointer}
    form.message{display:flex;flex-direction:column;gap:8px}
    select,input,textarea{background:transparent;border:1px solid rgba(255,255,255,0.04);color:#e6f3f2;padding:10px;border-radius:8px}
    .small{font-size:13px;color:var(--muted)}
    @media(max-width:900px){.grid{grid-template-columns:1fr}.layout{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <header>
    <img src="images/wss-gps-logo.png" alt="WSS">
    <div style="flex:1">
      <div style="font-weight:700">Panel de Control</div>
      <div class="small">Resumen del Día</div>
    </div>
    <div style="display:flex;gap:16px;align-items:center">
      <div class="small"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></div>
      <a href="logout.php" style="color:#e6f3f2;text-decoration:none">Salir</a>
    </div>
  </header>

  <div class="container">
    <div class="title">Resumen del Día</div>

    <div class="grid">
      <div class="card"><h4>Empleados Activos</h4><div class="value" id="empleadosActivos">—</div></div>
      <div class="card"><h4>Registros Hoy</h4><div class="value" id="registrosHoy">—</div></div>
      <div class="card"><h4>Último Registro</h4><div class="value" id="ultimoRegistro">—</div></div>
    </div>

    <div class="layout">
      <div>
        <div class="panel">
          <h3>Actividad Reciente</h3>
          <div id="recentList" style="margin-top:12px"></div>
        </div>
        
        <div class="panel" style="margin-top:16px">
          <h3>Herramientas</h3>
          <div class="shortcut-grid">
            <div class="shortcut"><div style="font-size:22px">📷</div><div style="font-weight:700;margin-top:8px">Registrar Fichaje</div><div class="small">Acceder a la cámara</div><div style="margin-top:8px"><a href="attendance/index.html" class="primary">Ir</a></div></div>
            <div class="shortcut"><div style="font-size:22px">📊</div><div style="font-weight:700;margin-top:8px">Reportes Detallados</div><div class="small">Ver registros y estadísticas</div><div style="margin-top:8px"><a href="admin_dashboard.php?from=<?php echo date('Y-m-d',strtotime('-7 days')); ?>&to=<?php echo date('Y-m-d'); ?>" class="primary">Abrir</a></div></div>
            <div class="shortcut"><div style="font-size:22px">👥</div><div style="font-weight:700;margin-top:8px">Gestión de Empleados</div><div class="small">Administrar empleados</div><div style="margin-top:8px"><a href="listar_usuarios.php" class="primary">Ir</a></div></div>
            <div class="shortcut"><div style="font-size:22px">⚙️</div><div style="font-weight:700;margin-top:8px">Configuración</div><div class="small">Ajustes del sistema</div><div style="margin-top:8px"><a href="setup_admin.php" class="primary">Abrir</a></div></div>
          </div>
        </div>
      </div>

      <div>
        <div class="panel">
          <h3>Tendencia Semanal</h3>
          <div id="trendChart" class="trend"></div>
        </div>

        <div class="panel" style="margin-top:16px">
          <h3>Centro de Mensajes</h3>
          <form class="message" id="msgForm">
            <select id="recipient">
              <option value="">Broadcast (todos)</option>
            </select>
            <input id="subject" placeholder="Asunto (opcional)">
            <textarea id="body" placeholder="Escribe tu mensaje aquí..."></textarea>
            <div style="display:flex;gap:8px;justify-content:flex-end"><button type="submit" class="primary">Enviar Mensaje</button></div>
            <div id="msgStatus" class="small"></div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    async function loadStats() {
      const res = await fetch('admin_stats.php', { credentials: 'same-origin' });
      const j = await res.json();
      if (j.success) {
        document.getElementById('empleadosActivos').innerText = j.empleados_activos;
        document.getElementById('registrosHoy').innerText = j.registros_hoy;
        document.getElementById('ultimoRegistro').innerText = j.ultimo_registro ? j.ultimo_registro : '—';
        renderTrend(j.trend);
      }
    }

    async function loadRecent() {
      const res = await fetch('admin_recent.php', { credentials: 'same-origin' });
      const j = await res.json();
      const container = document.getElementById('recentList');
      container.innerHTML = '';
      if (j.success) {
        j.recent.forEach(it => {
          const el = document.createElement('div'); el.className = 'recent-item';
          const avatar = document.createElement('div'); avatar.className = 'avatar';
          const img = document.createElement('img'); img.src = it.photo_path ? it.photo_path : 'images/default-avatar.png'; img.alt = it.usuario;
          avatar.appendChild(img);
          const meta = document.createElement('div'); meta.className = 'meta';
          const title = document.createElement('b'); title.textContent = it.usuario + ' • ' + (it.tipo==='in'?'INGRESO':'SALIDA');
          const info = document.createElement('div'); info.className = 'small'; info.textContent = it.observacion ? it.observacion : '';
          meta.appendChild(title); meta.appendChild(info);
          const time = document.createElement('div'); time.className = 'small'; time.textContent = new Date(it.timestamp).toLocaleString();
          el.appendChild(avatar); el.appendChild(meta); el.appendChild(time);
          container.appendChild(el);
        });
      }
    }

    function renderTrend(trend) {
      const el = document.getElementById('trendChart');
      // simple textual chart fallback
      el.innerHTML = '';
      const labels = trend.labels.join(' ');
      const invals = trend.ingresos.join(' ');
      const outvals = trend.salidas.join(' ');
      el.innerHTML = `<div class="small">Días: ${labels}</div><div class="small">Ingresos: ${invals}</div><div class="small">Salidas: ${outvals}</div>`;
    }

    async function loadUsersIntoSelect() {
      const res = await fetch('listar_usuarios.php', { credentials: 'same-origin' });
      const j = await res.json();
      if (j.success) {
        const sel = document.getElementById('recipient');
        j.usuarios.forEach(u => {
          const opt = document.createElement('option'); opt.value = u.id; opt.textContent = u.usuario; sel.appendChild(opt);
        });
      }
    }

    document.getElementById('msgForm').addEventListener('submit', async (e)=>{
      e.preventDefault();
      const recipient = document.getElementById('recipient').value || '';
      const subj = document.getElementById('subject').value || '';
      const body = document.getElementById('body').value || '';
      const status = document.getElementById('msgStatus');
      status.innerText = 'Enviando...';
      try {
        const res = await fetch('admin_send_message.php', { method:'POST', credentials:'same-origin', headers:{'Content-Type':'application/json'}, body: JSON.stringify({recipient_id: recipient, subject: subj, body}) });
        const j = await res.json();
        if (j.success) { status.innerText = 'Mensaje enviado'; document.getElementById('body').value = ''; }
        else status.innerText = 'Error: '+(j.error||'');
      } catch(err) { status.innerText = 'Error de conexión'; }
    });

    // init
    loadStats(); loadRecent(); loadUsersIntoSelect();
    // refresh every 45s
    setInterval(()=>{ loadStats(); loadRecent(); }, 45000);
  </script>
  
</body>
</html>
