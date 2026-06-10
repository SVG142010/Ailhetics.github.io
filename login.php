<?php
// ══════════════════════════════════════════════════════════════
//  AILHETICS — login.php
// ══════════════════════════════════════════════════════════════
require_once 'config.php';

redirectIfLoggedIn(); // Si ya está logueado, va directo al chat

$loginError = '';
$redirect = $_GET['redirect'] ?? 'chat.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDB();
    if (!$conn) {
        $loginError = 'ERROR DE CONEXIÓN A BASE DE DATOS';
    } else {
        $usuario = trim($_POST['usuario'] ?? '');
        $pass    = $_POST['password'] ?? '';
        $stmt = mysqli_prepare($conn, "SELECT * FROM usuarios WHERE usuario = ?");
        mysqli_stmt_bind_param($stmt, 's', $usuario);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $fila = mysqli_fetch_assoc($res);
        if ($fila && password_verify($pass, $fila['password'])) {
            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['nombre']  = $fila['nombre'] ?? $fila['usuario'];
            $_SESSION['uid']     = $fila['id'];
            mysqli_close($conn);
            header('Location: chat.php');
            exit();
        } else {
            $loginError = 'CREDENCIALES INCORRECTAS';
        }
        mysqli_close($conn);
    }
}

htmlHead('Acceso IA', <<<CSS
body{min-height:100vh;display:flex;align-items:center;justify-content:center;overflow:hidden;}
.top-bar{position:fixed;top:0;left:0;right:0;display:flex;justify-content:space-between;align-items:center;padding:1rem 2rem;z-index:10;}
.nav-a{font-family:'Share Tech Mono',monospace;font-size:.68rem;color:var(--muted);text-decoration:none;letter-spacing:2px;display:flex;align-items:center;gap:.4rem;transition:color .3s;}
.nav-a:hover{color:var(--accent);}
.bg-glow{position:fixed;width:650px;height:650px;background:radial-gradient(circle,rgba(0,245,160,.055) 0%,transparent 65%);top:50%;left:50%;transform:translate(-50%,-50%);pointer-events:none;animation:gp 4s ease-in-out infinite;}
@keyframes gp{0%,100%{opacity:.5;transform:translate(-50%,-50%) scale(1);}50%{opacity:1;transform:translate(-50%,-50%) scale(1.08);}}
.login-wrap{position:relative;z-index:1;width:100%;max-width:420px;padding:1rem;}
.login-card{background:var(--card);border:1px solid var(--border);padding:3.2rem 2.8rem;position:relative;box-shadow:0 0 80px rgba(0,245,160,.06),inset 0 1px 0 rgba(0,245,160,.1);animation:su .6s ease forwards;transition:background .4s;}
@keyframes su{from{opacity:0;transform:translateY(28px);}to{opacity:1;transform:translateY(0);}}
.login-card::before,.login-card::after{content:'';position:absolute;width:18px;height:18px;border-color:var(--accent);border-style:solid;}
.login-card::before{top:-1px;left:-1px;border-width:2px 0 0 2px;}
.login-card::after{bottom:-1px;right:-1px;border-width:0 2px 2px 0;}
.brand{text-align:center;margin-bottom:2.2rem;}
.brand-logo{display:block;margin:0 auto 0.6rem;height:70px;width:auto;filter:drop-shadow(0 0 14px rgba(0,245,160,.3));}
[data-theme="light"] .brand-logo{filter:drop-shadow(0 0 10px rgba(0,140,80,.2)) brightness(.8);}
.brand-sub{font-family:'Share Tech Mono',monospace;font-size:.62rem;color:var(--muted);letter-spacing:3px;}
.divider{display:flex;align-items:center;gap:.9rem;margin-bottom:1.8rem;}
.div-line{flex:1;height:1px;background:var(--border);}
.div-txt{font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);letter-spacing:2px;}
.fg{margin-bottom:1.3rem;}
.flbl{display:block;font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);letter-spacing:3px;text-transform:uppercase;margin-bottom:.5rem;}
.iw{position:relative;}
.finp{width:100%;background:var(--surface);border:1px solid var(--border);color:var(--text);padding:.85rem 1rem .85rem 2.8rem;font-family:'Rajdhani',sans-serif;font-size:.97rem;font-weight:600;outline:none;transition:all .3s;}
.finp:focus{border-color:var(--accent);background:rgba(0,245,160,.03);box-shadow:0 0 18px rgba(0,245,160,.07);}
.finp::placeholder{color:var(--muted);font-weight:300;}
.iico{position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.85rem;pointer-events:none;transition:color .3s;}
.iw:focus-within .iico{color:var(--accent);}
.ff{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.8rem;}
.rlbl{display:flex;align-items:center;gap:.45rem;font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);letter-spacing:1px;cursor:none;}
.rchk{width:13px;height:13px;background:var(--surface);border:1px solid var(--border);appearance:none;cursor:none;position:relative;flex-shrink:0;}
.rchk:checked{background:var(--accent);border-color:var(--accent);}
.rchk:checked::after{content:'✓';position:absolute;top:-1px;left:1px;font-size:9px;color:#050507;}
.fgt{font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);text-decoration:none;letter-spacing:1px;transition:color .3s;}
.fgt:hover{color:var(--accent);}
.btn-login{width:100%;background:var(--accent);color:#050507;border:none;padding:1.05rem;font-family:'Bebas Neue',sans-serif;font-size:1.25rem;letter-spacing:5px;cursor:pointer;transition:all .3s;position:relative;overflow:hidden;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,10px 100%,0 calc(100% - 10px));margin-bottom:1.4rem;}
.btn-login::before{content:'';position:absolute;inset:0;background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent);transform:translateX(-100%);transition:transform .5s;}
.btn-login:hover{background:var(--accent2);box-shadow:0 0 28px rgba(0,212,255,.28);}
.btn-login:hover::before{transform:translateX(100%);}
.reg{text-align:center;font-family:'Share Tech Mono',monospace;font-size:.62rem;color:var(--muted);letter-spacing:1px;}
.reg a{color:var(--accent);text-decoration:none;margin-left:.4rem;transition:opacity .3s;}
.reg a:hover{opacity:.7;}
.err-msg{background:rgba(255,60,90,.1);border:1px solid rgba(255,60,90,.3);color:var(--danger);padding:.7rem 1rem;font-family:'Share Tech Mono',monospace;font-size:.66rem;letter-spacing:1px;margin-bottom:1.3rem;}
.status{position:fixed;bottom:1.8rem;left:50%;transform:translateX(-50%);font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);letter-spacing:3px;display:flex;align-items:center;gap:.45rem;}
.sdot{width:5px;height:5px;background:var(--accent);border-radius:50%;animation:bl 2s ease infinite;}
@keyframes bl{0%,100%{opacity:1;}50%{opacity:.2;}}
/* Banner de contexto */
.ia-banner{background:rgba(0,245,160,.06);border:1px solid rgba(0,245,160,.2);padding:.8rem 1.1rem;margin-bottom:1.5rem;text-align:center;}
.ia-banner-txt{font-family:'Share Tech Mono',monospace;font-size:.6rem;color:var(--accent);letter-spacing:1.5px;line-height:1.7;}
CSS);
?>
<div class="bg-glow"></div>
<div class="top-bar">
  <a href="index.php" class="nav-a">← INICIO</a>
  <div style="display:flex;align-items:center;gap:1.5rem;">
    <a href="catalogo.php" class="nav-a">🛒 CATÁLOGO</a>
    <div class="toggle-wrap">
      <span class="toggle-lbl" id="tLbl">OSCURO</span>
      <button class="theme-btn" onclick="toggleTheme()"></button>
    </div>
  </div>
</div>

<div class="login-wrap">
  <div class="login-card">
    <div class="brand">
      <img src="logo.png" alt="Ailhetics" class="brand-logo" onerror="this.style.display='none'">
      <span class="brand-sub">ACCESO AL ASESOR IA</span>
    </div>

    <!-- Banner informativo -->
    <div class="ia-banner">
      <div class="ia-banner-txt">⚡ EL CHAT IA REQUIERE UNA CUENTA<br>ES GRATIS — REGÍSTRATE EN SEGUNDOS</div>
    </div>

    <div class="divider"><div class="div-line"></div><span class="div-txt">IDENTIFICACIÓN</span><div class="div-line"></div></div>
    <?php if ($loginError): ?>
      <div class="err-msg">⚠ <?= htmlspecialchars($loginError) ?></div>
    <?php endif; ?>
    <form method="POST" action="login.php">
      <div class="fg">
        <label class="flbl">USUARIO</label>
        <div class="iw"><span class="iico">◈</span><input type="text" name="usuario" class="finp" placeholder="tu_usuario" autocomplete="off" required></div>
      </div>
      <div class="fg">
        <label class="flbl">CONTRASEÑA</label>
        <div class="iw"><span class="iico">◉</span><input type="password" name="password" class="finp" placeholder="••••••••" required></div>
      </div>
      <div class="ff">
        <label class="rlbl"><input type="checkbox" class="rchk"> RECORDARME</label>
        <a href="#" class="fgt">¿OLVIDASTE TU CLAVE?</a>
      </div>
      <button type="submit" class="btn-login">INGRESAR AL CHAT IA</button>
    </form>
    <div class="reg">¿NO TIENES CUENTA? <a href="registro.php">REGÍSTRATE AQUÍ</a></div>
  </div>
</div>

<div class="status"><div class="sdot"></div>SISTEMA ACTIVO — AILHETICS AI v2.0</div>
<script><?= sharedJS() ?></script>
</body></html>
