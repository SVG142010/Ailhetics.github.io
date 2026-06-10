<?php
// ══════════════════════════════════════════════════════════════
//  AILHETICS — registro.php
// ══════════════════════════════════════════════════════════════
require_once 'config.php';

redirectIfLoggedIn();

$regError = '';
$regOk = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDB();
    if (!$conn) {
        $regError = 'ERROR DE CONEXIÓN A BASE DE DATOS';
    } else {
        $usuario = trim($_POST['usuario'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $nombre  = trim($_POST['nombre'] ?? '');
        $pass    = $_POST['password'] ?? '';
        $pass2   = $_POST['password2'] ?? '';

        if (strlen($usuario) < 3) {
            $regError = 'EL USUARIO DEBE TENER AL MENOS 3 CARACTERES';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $regError = 'EMAIL INVÁLIDO';
        } elseif (strlen($pass) < 6) {
            $regError = 'LA CONTRASEÑA DEBE TENER AL MENOS 6 CARACTERES';
        } elseif ($pass !== $pass2) {
            $regError = 'LAS CONTRASEÑAS NO COINCIDEN';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO usuarios (usuario, email, nombre, password) VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($stmt, 'ssss', $usuario, $email, $nombre, $hash);
            if (mysqli_stmt_execute($stmt)) {
                $regOk = true;
            } else {
                $err = mysqli_error($conn);
                if (strpos($err, 'usuario') !== false) {
                    $regError = 'ESE USUARIO YA EXISTE';
                } elseif (strpos($err, 'email') !== false) {
                    $regError = 'ESE EMAIL YA ESTÁ REGISTRADO';
                } else {
                    $regError = 'ERROR AL REGISTRAR. INTENTA DE NUEVO.';
                }
            }
        }
        mysqli_close($conn);
    }
}

htmlHead('Registro', <<<CSS
body{min-height:100vh;display:flex;align-items:center;justify-content:center;overflow:hidden;}
.top-bar{position:fixed;top:0;left:0;right:0;display:flex;justify-content:space-between;align-items:center;padding:1rem 2rem;z-index:10;}
.nav-a{font-family:'Share Tech Mono',monospace;font-size:.68rem;color:var(--muted);text-decoration:none;letter-spacing:2px;display:flex;align-items:center;gap:.4rem;transition:color .3s;}
.nav-a:hover{color:var(--accent);}
.bg-glow{position:fixed;width:650px;height:650px;background:radial-gradient(circle,rgba(0,245,160,.055) 0%,transparent 65%);top:50%;left:50%;transform:translate(-50%,-50%);pointer-events:none;animation:gp 4s ease-in-out infinite;}
@keyframes gp{0%,100%{opacity:.5;transform:translate(-50%,-50%) scale(1);}50%{opacity:1;transform:translate(-50%,-50%) scale(1.08);}}
.reg-wrap{position:relative;z-index:1;width:100%;max-width:480px;padding:1rem;}
.reg-card{background:var(--card);border:1px solid var(--border);padding:2.8rem 2.6rem;position:relative;box-shadow:0 0 80px rgba(0,245,160,.06);animation:su .6s ease forwards;transition:background .4s;}
@keyframes su{from{opacity:0;transform:translateY(28px);}to{opacity:1;transform:translateY(0);}}
.reg-card::before,.reg-card::after{content:'';position:absolute;width:18px;height:18px;border-color:var(--accent);border-style:solid;}
.reg-card::before{top:-1px;left:-1px;border-width:2px 0 0 2px;}
.reg-card::after{bottom:-1px;right:-1px;border-width:0 2px 2px 0;}
.brand{text-align:center;margin-bottom:1.8rem;}
.brand-sub{font-family:'Share Tech Mono',monospace;font-size:.62rem;color:var(--muted);letter-spacing:3px;}
.brand-title{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:4px;background:linear-gradient(90deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:.3rem;}
.divider{display:flex;align-items:center;gap:.9rem;margin-bottom:1.5rem;}
.div-line{flex:1;height:1px;background:var(--border);}
.div-txt{font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);letter-spacing:2px;}
.fg{margin-bottom:1.1rem;}
.flbl{display:block;font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);letter-spacing:3px;text-transform:uppercase;margin-bottom:.5rem;}
.iw{position:relative;}
.finp{width:100%;background:var(--surface);border:1px solid var(--border);color:var(--text);padding:.8rem 1rem .8rem 2.8rem;font-family:'Rajdhani',sans-serif;font-size:.95rem;font-weight:600;outline:none;transition:all .3s;}
.finp:focus{border-color:var(--accent);background:rgba(0,245,160,.03);}
.finp::placeholder{color:var(--muted);font-weight:300;}
.iico{position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.85rem;pointer-events:none;transition:color .3s;}
.iw:focus-within .iico{color:var(--accent);}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
.btn-reg{width:100%;background:var(--accent);color:#050507;border:none;padding:1rem;font-family:'Bebas Neue',sans-serif;font-size:1.2rem;letter-spacing:5px;cursor:pointer;transition:all .3s;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,10px 100%,0 calc(100% - 10px));margin-top:.5rem;}
.btn-reg:hover{background:var(--accent2);}
.login-link{text-align:center;font-family:'Share Tech Mono',monospace;font-size:.62rem;color:var(--muted);letter-spacing:1px;margin-top:1.2rem;}
.login-link a{color:var(--accent);text-decoration:none;margin-left:.4rem;}
.login-link a:hover{opacity:.7;}
.err-msg{background:rgba(255,60,90,.1);border:1px solid rgba(255,60,90,.3);color:var(--danger);padding:.7rem 1rem;font-family:'Share Tech Mono',monospace;font-size:.66rem;letter-spacing:1px;margin-bottom:1.2rem;}
.ok-msg{background:rgba(0,245,160,.1);border:1px solid rgba(0,245,160,.3);color:var(--accent);padding:.7rem 1rem;font-family:'Share Tech Mono',monospace;font-size:.66rem;letter-spacing:1px;margin-bottom:1.2rem;text-align:center;}
CSS);
?>
<div class="bg-glow"></div>
<div class="top-bar">
  <a href="login.php" class="nav-a">← VOLVER AL LOGIN</a>
  <div class="toggle-wrap">
    <span class="toggle-lbl" id="tLbl">OSCURO</span>
    <button class="theme-btn" onclick="toggleTheme()"></button>
  </div>
</div>
<div class="reg-wrap">
  <div class="reg-card">
    <div class="brand">
      <div class="brand-title">AILHETICS</div>
      <span class="brand-sub">CREAR CUENTA NUEVA</span>
    </div>
    <div class="divider"><div class="div-line"></div><span class="div-txt">REGISTRO</span><div class="div-line"></div></div>
    <?php if ($regError): ?>
      <div class="err-msg">⚠ <?= htmlspecialchars($regError) ?></div>
    <?php endif; ?>
    <?php if ($regOk): ?>
      <div class="ok-msg">✓ CUENTA CREADA EXITOSAMENTE<br><a href="login.php" style="color:var(--accent2);">IR AL LOGIN →</a></div>
    <?php else: ?>
    <form method="POST" action="registro.php">
      <div class="fg">
        <label class="flbl">NOMBRE COMPLETO</label>
        <div class="iw"><span class="iico">◎</span><input type="text" name="nombre" class="finp" placeholder="Tu nombre" required></div>
      </div>
      <div class="frow">
        <div class="fg">
          <label class="flbl">USUARIO</label>
          <div class="iw"><span class="iico">◈</span><input type="text" name="usuario" class="finp" placeholder="usuario_único" autocomplete="off" required></div>
        </div>
        <div class="fg">
          <label class="flbl">EMAIL</label>
          <div class="iw"><span class="iico">@</span><input type="email" name="email" class="finp" placeholder="tu@email.com" required></div>
        </div>
      </div>
      <div class="frow">
        <div class="fg">
          <label class="flbl">CONTRASEÑA</label>
          <div class="iw"><span class="iico">◉</span><input type="password" name="password" class="finp" placeholder="mín. 6 chars" required></div>
        </div>
        <div class="fg">
          <label class="flbl">CONFIRMAR</label>
          <div class="iw"><span class="iico">◉</span><input type="password" name="password2" class="finp" placeholder="repite clave" required></div>
        </div>
      </div>
      <button type="submit" class="btn-reg">CREAR CUENTA ▸</button>
    </form>
    <?php endif; ?>
    <div class="login-link">¿YA TIENES CUENTA? <a href="login.php">INICIA SESIÓN</a></div>
  </div>
</div>
<script><?= sharedJS() ?></script>
</body></html>
