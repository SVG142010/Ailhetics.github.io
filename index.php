<?php
// ══════════════════════════════════════════════════════════════
//  AILHETICS — index.php  (Página principal PÚBLICA)
// ══════════════════════════════════════════════════════════════
require_once 'config.php';

$isLogged = isLoggedIn();
$usuario  = $_SESSION['usuario'] ?? '';
$nombre   = $_SESSION['nombre']  ?? $usuario;

htmlHead('Performance Redefined', <<<CSS
html,body{overflow-x:hidden;}
nav{position:fixed;top:0;left:0;right:0;z-index:100;display:flex;justify-content:space-between;align-items:center;padding:.85rem 3rem;backdrop-filter:blur(20px);background:var(--nav-bg);border-bottom:1px solid var(--border);transition:background .4s;}
.nav-logo a{display:flex;align-items:center;}
.nav-logo img{height:52px;width:auto;filter:drop-shadow(0 0 12px rgba(0,245,160,.3));transition:filter .3s;}
[data-theme="light"] .nav-logo img{filter:drop-shadow(0 0 8px rgba(0,140,80,.2)) brightness(.8);}
nav ul{list-style:none;display:flex;gap:1.6rem;align-items:center;flex-wrap:wrap;}
nav a{text-decoration:none;color:var(--muted);font-size:.78rem;letter-spacing:2px;text-transform:uppercase;font-weight:600;transition:color .3s;position:relative;}
nav a::after{content:'';position:absolute;bottom:-4px;left:0;width:0;height:1px;background:var(--accent);transition:width .3s;}
nav a:hover{color:var(--accent);}
nav a:hover::after{width:100%;}
.nav-cta{border:1px solid var(--accent)!important;color:var(--accent)!important;padding:.4rem 1.1rem;font-family:'Share Tech Mono',monospace;font-size:.68rem!important;}
.nav-cta:hover{background:var(--accent)!important;color:var(--bg)!important;}
.nav-cta::after{display:none!important;}
.nav-user{font-family:'Share Tech Mono',monospace;font-size:.65rem;color:var(--accent);letter-spacing:1px;}
.nav-salir{color:var(--danger)!important;}

#hero{min-height:100vh;display:flex;align-items:center;position:relative;padding:0 4rem;overflow:hidden;}
.hero-bg{position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 70% 50%,rgba(0,212,255,.06) 0%,transparent 60%),radial-gradient(ellipse 50% 80% at 20% 80%,rgba(0,245,160,.05) 0%,transparent 50%);}
.hero-scan{position:absolute;left:0;top:50%;width:100%;height:1px;background:linear-gradient(90deg,transparent,var(--accent),transparent);opacity:.07;animation:scan 5s ease-in-out infinite;}
@keyframes scan{0%,100%{top:15%;opacity:0;}50%{top:85%;opacity:.14;}}
.hero-content{position:relative;z-index:1;max-width:720px;}
.hero-tag{font-family:'Share Tech Mono',monospace;font-size:.7rem;color:var(--accent);letter-spacing:3px;margin-bottom:1.4rem;display:flex;align-items:center;gap:.6rem;}
.hero-tag::before{content:'';width:28px;height:1px;background:var(--accent);}
h1{font-family:'Bebas Neue',sans-serif;font-size:clamp(3.8rem,9vw,8.5rem);line-height:.9;letter-spacing:2px;margin-bottom:1.4rem;}
h1 .l1{display:block;color:var(--text);}
h1 .l2{display:block;background:linear-gradient(90deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
h1 .l3{display:block;color:var(--muted);font-size:52%;}
.hero-desc{font-size:1rem;color:var(--muted);max-width:450px;line-height:1.85;margin-bottom:2.5rem;font-weight:300;}
.hero-btns{display:flex;gap:1.2rem;flex-wrap:wrap;}
.btn-primary{display:inline-flex;align-items:center;gap:.6rem;background:var(--accent);color:#050507;padding:.88rem 2.1rem;font-family:'Bebas Neue',sans-serif;font-size:1rem;letter-spacing:3px;text-decoration:none;transition:all .3s;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,10px 100%,0 calc(100% - 10px));}
.btn-primary:hover{background:var(--accent2);box-shadow:0 0 32px rgba(0,245,160,.3);transform:translateY(-2px);}
.btn-secondary{display:inline-flex;align-items:center;gap:.6rem;border:1px solid var(--border);color:var(--text);padding:.88rem 2.1rem;font-family:'Bebas Neue',sans-serif;font-size:1rem;letter-spacing:3px;text-decoration:none;transition:all .3s;}
.btn-secondary:hover{border-color:var(--accent);color:var(--accent);}

#featured{padding:8rem 4rem;background:var(--bg);transition:background .4s;position:relative;z-index:1;}
.sec-hdr{text-align:center;margin-bottom:4rem;}
.sec-tag{font-family:'Share Tech Mono',monospace;font-size:.66rem;color:var(--accent);letter-spacing:4px;text-transform:uppercase;margin-bottom:.7rem;display:block;}
.sec-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.2rem,4.5vw,3.8rem);letter-spacing:3px;color:var(--text);}
.sec-title span{background:linear-gradient(90deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.feat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1.5px;background:var(--border);}
.feat-card{background:var(--card);position:relative;overflow:hidden;transition:all .32s;display:flex;flex-direction:column;cursor:none;}
.feat-card:hover{background:#16161f;transform:translateY(-3px);box-shadow:0 12px 35px rgba(0,0,0,.4);}
[data-theme="light"] .feat-card:hover{background:#f0f4f0;}
.feat-card::before{content:'';position:absolute;top:0;left:0;width:0;height:2px;background:linear-gradient(90deg,var(--accent),var(--accent2));transition:width .4s;z-index:2;}
.feat-card:hover::before{width:100%;}
.feat-badge{position:absolute;top:.8rem;left:.8rem;z-index:3;font-family:'Share Tech Mono',monospace;font-size:.52rem;letter-spacing:2px;padding:.24rem .54rem;}
.feat-badge.hot{background:var(--danger);color:#fff;}
.feat-badge.new{background:var(--accent);color:#050507;}
.feat-badge.off{background:#f5a623;color:#050507;}
.feat-img{width:100%;height:195px;overflow:hidden;flex-shrink:0;background:var(--surface);}
.feat-img img{width:100%;height:100%;object-fit:cover;transition:transform .55s,filter .4s;filter:brightness(.78);}
.feat-card:hover .feat-img img{transform:scale(1.07);filter:brightness(.95);}
.feat-info{padding:1.05rem;display:flex;flex-direction:column;gap:.38rem;flex:1;}
.feat-cat{font-family:'Share Tech Mono',monospace;font-size:.5rem;color:var(--accent);letter-spacing:3px;opacity:.7;}
.feat-name{font-family:'Bebas Neue',sans-serif;font-size:1.2rem;letter-spacing:2px;color:var(--text);line-height:1.1;}
.feat-desc{font-size:.79rem;color:var(--muted);line-height:1.62;font-weight:300;flex:1;}
.feat-footer{padding:.85rem 1.05rem;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;background:var(--surface);}
.feat-price{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:var(--accent);letter-spacing:1px;}
.feat-btn{display:inline-flex;align-items:center;gap:.5rem;background:transparent;border:1px solid var(--accent);color:var(--accent);padding:.45rem .95rem;font-family:'Bebas Neue',sans-serif;font-size:.82rem;letter-spacing:2px;text-decoration:none;transition:all .3s;clip-path:polygon(0 0,calc(100% - 6px) 0,100% 6px,100% 100%,6px 100%,0 calc(100% - 6px));}
.feat-btn:hover{background:var(--accent);color:var(--bg);}

#ai-sec{padding:8rem 4rem;background:var(--surface);position:relative;z-index:1;}
.ai-grid{display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;}
.ai-feats{list-style:none;display:flex;flex-direction:column;gap:.8rem;margin:1.5rem 0;}
.ai-feats li{display:flex;align-items:center;gap:.8rem;font-size:.88rem;color:var(--text);font-weight:600;letter-spacing:1px;}
.ai-feats li::before{content:'▸';color:var(--accent);font-size:.72rem;}
.ai-mock{background:var(--card);border:1px solid var(--border);}
.mock-hdr{background:var(--surface);padding:.85rem 1.3rem;display:flex;align-items:center;gap:.55rem;border-bottom:1px solid var(--border);}
.mdot{width:7px;height:7px;border-radius:50%;}
.mr{background:var(--danger)}.my{background:#f5a623}.mg{background:var(--accent)}
.mock-ttl{font-family:'Share Tech Mono',monospace;font-size:.62rem;color:var(--muted);letter-spacing:2px;margin-left:auto;}
.mock-body{padding:1.2rem;display:flex;flex-direction:column;gap:.9rem;min-height:200px;}
.cmsg{display:flex;gap:.55rem;align-items:flex-start;}
.cav{width:25px;height:25px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:.62rem;font-family:'Share Tech Mono',monospace;}
.cav-ai{background:linear-gradient(135deg,var(--accent),var(--accent2));color:#050507;}
.cav-u{background:var(--surface);border:1px solid var(--border);color:var(--muted);}
.cbbl{background:var(--surface);border:1px solid var(--border);padding:.6rem .85rem;font-size:.76rem;line-height:1.6;color:var(--text);}
.cmsg.cu{flex-direction:row-reverse;}
.cmsg.cu .cbbl{background:rgba(0,245,160,.07);border-color:rgba(0,245,160,.2);}

footer{background:var(--bg);border-top:1px solid var(--border);padding:2rem 4rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;position:relative;z-index:1;}
.ft-copy{font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);letter-spacing:2px;}
.ft-links{display:flex;gap:1.5rem;}
.ft-links a{font-family:'Share Tech Mono',monospace;font-size:.6rem;color:var(--muted);text-decoration:none;letter-spacing:2px;transition:color .3s;}
.ft-links a:hover{color:var(--accent);}
CSS);
?>

<nav>
  <div class="nav-logo">
    <a href="index.php">
      <img src="logo.png" alt="Ailhetics" onerror="this.outerHTML='<span style=\'font-family:Bebas Neue,sans-serif;font-size:1.4rem;color:var(--accent);letter-spacing:3px;\'>AILHETICS</span>'">
    </a>
  </div>
  <ul>
    <li><a href="catalogo.php">Catálogo</a></li>
    <li><a href="#ai-sec">IA</a></li>
    <?php if ($isLogged): ?>
      <li><span class="nav-user">◈ <?= htmlspecialchars(strtoupper($nombre)) ?></span></li>
      <li><a href="chat.php" class="nav-cta">CHAT IA →</a></li>
      <li><a href="logout.php" class="nav-salir">SALIR</a></li>
    <?php else: ?>
      <li><a href="login.php" class="nav-cta">CHAT IA →</a></li>
    <?php endif; ?>
    <li>
      <div class="toggle-wrap">
        <span class="toggle-lbl" id="tLbl">OSCURO</span>
        <button class="theme-btn" onclick="toggleTheme()"></button>
      </div>
    </li>
  </ul>
</nav>

<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-scan"></div>
  <div class="hero-content">
    <div class="hero-tag">SANTANDER, COLOMBIA — HIGH PERFORMANCE</div>
    <h1>
      <span class="l1">EQUÍPATE</span>
      <span class="l2">SIN LÍMITES</span>
      <span class="l3">HIGH PERFORMANCE GEAR — AILHETICS</span>
    </h1>
    <p class="hero-desc">Tu plataforma inteligente de equipamiento deportivo. Productos de alta performance y asesoría con IA personalizada.</p>
    <div class="hero-btns">
      <a href="catalogo.php" class="btn-primary">VER CATÁLOGO ▸</a>
      <a href="<?= $isLogged ? 'chat.php' : 'login.php' ?>" class="btn-secondary">ASESOR IA ⚡</a>
    </div>
  </div>
</section>

<section id="featured" style="position:relative;z-index:1;">
  <div class="sec-hdr">
    <span class="sec-tag">// PRODUCTOS DESTACADOS</span>
    <h2 class="sec-title">TOP <span>SELECCIÓN</span></h2>
  </div>
  <div class="feat-grid" id="featGrid"></div>
  <div style="text-align:center;margin-top:3rem;">
    <a href="catalogo.php" class="btn-primary">VER CATÁLOGO COMPLETO →</a>
  </div>
</section>

<section id="ai-sec">
  <div class="ai-grid">
    <div>
      <div class="sec-hdr" style="text-align:left;margin-bottom:1.5rem;">
        <span class="sec-tag">// INTELIGENCIA ARTIFICIAL</span>
        <h2 class="sec-title">ASESOR <span>IA</span></h2>
      </div>
      <p style="color:var(--muted);line-height:1.9;font-size:.95rem;font-weight:300;margin-bottom:1rem;">Tu entrenador y nutricionista personal potenciado por IA. Planes personalizados según tu cuerpo y objetivos.</p>
      <ul class="ai-feats">
        <li>Cálculo de calorías y macronutrientes</li>
        <li>Planes de entrenamiento estructurados</li>
        <li>Recomendaciones de suplementación</li>
        <li>Nutrición pre y post entreno</li>
        <li>Productos Ailhetics según tu objetivo</li>
      </ul>
      <a href="<?= $isLogged ? 'chat.php' : 'login.php' ?>" class="btn-primary">
        <?= $isLogged ? 'IR AL CHAT IA ⚡' : 'ACCEDER AL CHAT IA ⚡' ?>
      </a>
    </div>
    <div class="ai-mock">
      <div class="mock-hdr">
        <div class="mdot mr"></div><div class="mdot my"></div><div class="mdot mg"></div>
        <div class="mock-ttl">AILHETICS AI v2.0</div>
      </div>
      <div class="mock-body">
        <div class="cmsg"><div class="cav cav-u">T</div><div class="cbbl">¿Cuántas calorías necesito para ganar músculo?</div></div>
        <div class="cmsg"><div class="cav cav-ai">AI</div><div class="cbbl">Con tu perfil calculo tu TDEE y te recomiendo un superávit de +300 kcal con distribución óptima de macros... <strong style="color:var(--accent)">▌</strong></div></div>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="ft-copy">© 2025 AILHETICS — SANTANDER, COLOMBIA</div>
  <div class="ft-links">
    <a href="catalogo.php">CATÁLOGO</a>
    <a href="<?= $isLogged ? 'chat.php' : 'login.php' ?>">CHAT IA</a>
    <?php if ($isLogged): ?>
      <a href="logout.php">SALIR</a>
    <?php else: ?>
      <a href="login.php">LOGIN</a>
    <?php endif; ?>
  </div>
</footer>

<script>
<?= sharedJS() ?>
var FEATURED=[
  {cat:'gym',name:'Barra Olímpica Pro 20kg',img:'https://images.unsplash.com/photo-1603287681836-b174ce5074c2?w=480&q=80',desc:'Acero cromado 20kg, 220cm. Capacidad 300kg.',price:489000,badge:'off'},
  {cat:'gym',name:'Rack de Potencia Completo',img:'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=480&q=80',desc:'Jaula multipower con jalón y polea baja.',price:1250000,badge:'hot'},
  {cat:'running',name:'Zapatilla Trail Run X1',img:'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=480&q=80',desc:'Suela Vibram 4mm, amortiguación reactiva.',price:385000,badge:'hot'},
  {cat:'suplementos',name:'Whey Protein 2kg Chocolate',img:'https://images.unsplash.com/photo-1553531580-2b80f1cd8a3a?w=480&q=80',desc:'27g proteína por porción. Aislada e hidrolizada.',price:145000,badge:'hot'},
  {cat:'gym',name:'Mancuernas Hex 10kg Par',img:'https://images.unsplash.com/photo-1577221084712-45b0445d2b00?w=480&q=80',desc:'Par de mancuernas hexagonales hierro macizo.',price:95000,badge:null},
  {cat:'suplementos',name:'Creatina Monohidratada 300g',img:'https://images.unsplash.com/photo-1607962837359-5e7e89f86776?w=480&q=80',desc:'Grado farmacéutico 99.9% pureza. 60 servicios.',price:68000,badge:'new'},
  {cat:'accesorios',name:'Guantes Entrenamiento Pro',img:'https://images.unsplash.com/photo-1571731956672-f2b94d7dd0cb?w=480&q=80',desc:'Cuero sintético reforzado, gel 5mm.',price:55000,badge:'off'},
  {cat:'running',name:'GPS Running Watch Pro',img:'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=480&q=80',desc:'GPS multi-banda, HR, VO2Max. 20h batería.',price:520000,badge:'new'}
];
(function(){
  var g=document.getElementById('featGrid');
  g.innerHTML=FEATURED.map(function(p){
    var b=p.badge?'<span class="feat-badge '+p.badge+'">'+(p.badge==='new'?'NUEVO':p.badge==='hot'?'🔥 TOP':'OFERTA')+'</span>':'';
    return '<div class="feat-card">'+b+'<div class="feat-img"><img src="'+p.img+'" alt="'+p.name+'" loading="lazy"></div><div class="feat-info"><div class="feat-cat">// '+p.cat.toUpperCase()+'</div><div class="feat-name">'+p.name+'</div><div class="feat-desc">'+p.desc+'</div></div><div class="feat-footer"><div class="feat-price">$ '+p.price.toLocaleString('es-CO')+'</div><a href="catalogo.php" class="feat-btn">VER ▸</a></div></div>';
  }).join('');
})();
</script>
</body></html>
