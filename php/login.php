<?php
require_once __DIR__ . '/db_users.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if (!$username || !$password) {
        $error = 'Usuario y contraseña requeridos.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            // Login OK
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: /WSS-GPS/php/FINALP.php');
            exit;
        } else {
            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceder - Sistema GPS</title>
    <style>
        :root{--green1:#0f6b59;--green2:#0b5a48;--accent:#0f8f6f}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:Inter, system-ui, Arial, sans-serif;background:#eef6f6;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .card{width:100%;max-width:980px;background:#fff;border-radius:14px;box-shadow:0 10px 30px rgba(16,24,40,0.08);overflow:hidden;display:flex}
        .left,.right{flex:1;padding:48px}
        .left{background:#fff}
        .right{background:linear-gradient(180deg,var(--green1),var(--green2));color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center}
        .logo{display:flex;align-items:center;gap:12px;margin-bottom:18px}
        .logo img{height:56px}
        h2{font-size:22px;margin-bottom:8px;color:#07231c}
        p.lead{color:#556;opacity:.9;margin-bottom:18px}
        .form{margin-top:8px}
        .field{margin-bottom:16px}
        .input{display:flex;align-items:center;background:#f2f4f3;border-radius:10px;padding:12px 14px;border:1px solid #eee}
        .input input{border:0;background:transparent;flex:1;font-size:15px}
        .btn{display:inline-block;padding:12px 26px;border-radius:28px;background:var(--accent);color:#fff;border:none;cursor:pointer;font-weight:700}
        .btn.ghost{background:transparent;border:1px solid rgba(255,255,255,0.3);}
        .right .cta{max-width:280px;text-align:center}
        .small{font-size:13px;color:#7a8b88}
        .error{color:#b52424;background:#fff3f3;border:1px solid #f2c4c4;padding:10px;border-radius:8px;margin-bottom:12px}
        @media (max-width:900px){.card{flex-direction:column}.right{padding:36px}.left{padding:24px}}
        /* icons */
        .icon{width:18px;height:18px;margin-right:10px;opacity:.7}
    </style>
</head>
<body>
    <div class="card">
        <div class="left">
            <div class="logo">
                <img src="images/wss-gps-logo.png" alt="WSS">
                <div>
                    <strong style="font-size:18px">WSS - Sistema de Control</strong>
                    <div style="font-size:13px;color:#7b8b88">Acceso al panel</div>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" class="form" autocomplete="on">
                <div class="field">
                    <label class="small">Usuario</label>
                    <div class="input">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 12c2.761 0 5-2.239 5-5s-2.239-5-5-5-5 2.239-5 5 2.239 5 5 5z" stroke="#6b7" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 21c0-3.866-3.582-7-8-7s-8 3.134-8 7" stroke="#6b7" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <input id="username" name="username" placeholder="Usuario" required autocomplete="username">
                    </div>
                </div>

                <div class="field">
                    <label class="small">Contraseña</label>
                    <div class="input">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="11" width="18" height="11" rx="2" stroke="#6b7" stroke-width="1.2"/><path d="M7 11V8a5 5 0 0 1 10 0v3" stroke="#6b7" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <input id="password" type="password" name="password" placeholder="Contraseña" required autocomplete="current-password">
                    </div>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:8px">
                    <a href="reset_user.php" class="small">¿Olvidaste tu contraseña?</a>
                    <button type="submit" class="btn">ENTRAR</button>
                </div>
            </form>
        </div>

        <div class="right">
            <div class="cta">
                <h3 style="margin-bottom:8px">¡Hola, Amigo!</h3>
                <p style="margin-bottom:18px;opacity:.95">Introduce tus datos personales y comienza tu jornada con nosotros</p>
                <a href="register_user.php" class="btn ghost">REGISTRARSE</a>
            </div>
        </div>
    </div>
</body>
</html>