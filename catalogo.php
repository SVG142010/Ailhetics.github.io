<?php
// ══════════════════════════════════════════════════════════════
//  AILHETICS — catalogo.php  (PÚBLICO — sin login requerido)
// ══════════════════════════════════════════════════════════════
require_once 'config.php';

$isLogged = isLoggedIn();
$usuario  = $_SESSION['usuario'] ?? '';
$nombre   = $_SESSION['nombre']  ?? $usuario;

htmlHead('Catálogo', <<<CSS
html{overflow-x:hidden;}
nav{position:fixed;top:0;left:0;right:0;z-index:200;display:flex;justify-content:space-between;align-items:center;padding:.85rem 3rem;backdrop-filter:blur(20px);background:var(--nav-bg);border-bottom:1px solid var(--border);transition:background .4s;}
.nav-logo a{display:flex;}.nav-logo img{height:50px;filter:drop-shadow(0 0 10px rgba(0,245,160,.3));}
[data-theme="light"] .nav-logo img{filter:drop-shadow(0 0 7px rgba(0,140,80,.2)) brightness(.8);}
.nav-right{display:flex;align-items:center;gap:1.2rem;}
.nav-link{font-family:'Share Tech Mono',monospace;font-size:.68rem;color:var(--muted);text-decoration:none;letter-spacing:2px;transition:color .3s;}
.nav-link:hover,.nav-link.active{color:var(--accent);}
.nav-user{font-family:'Share Tech Mono',monospace;font-size:.65rem;color:var(--accent);letter-spacing:1px;}
.cart-btn{position:relative;background:transparent;border:1px solid var(--border);color:var(--text);padding:.4rem 1rem;font-family:'Share Tech Mono',monospace;font-size:.68rem;letter-spacing:2px;cursor:none;transition:all .3s;display:flex;align-items:center;gap:.45rem;}
.cart-btn:hover{border-color:var(--accent);color:var(--accent);}
.cart-badge{background:var(--accent);color:#050507;border-radius:50%;width:17px;height:17px;display:flex;align-items:center;justify-content:center;font-size:.58rem;font-weight:700;position:absolute;top:-7px;right:-7px;transition:transform .3s;}
.cart-badge.bump{transform:scale(1.5);}
.cat-hero{padding:6.5rem 3rem 2.5rem;border-bottom:1px solid var(--border);background:linear-gradient(180deg,var(--bg),var(--surface));}
.cat-hero-inner{max-width:1400px;margin:0 auto;display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1.2rem;}
.cat-tag{font-family:'Share Tech Mono',monospace;font-size:.64rem;color:var(--accent);letter-spacing:4px;margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem;}
.cat-tag::before{content:'';width:20px;height:1px;background:var(--accent);}
.cat-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.2rem,5vw,4rem);letter-spacing:3px;line-height:.95;}
.cat-title span{background:linear-gradient(90deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.cat-count{font-family:'Share Tech Mono',monospace;font-size:.64rem;color:var(--muted);letter-spacing:2px;}
.filter-bar{position:sticky;top:68px;z-index:100;background:var(--surface);border-bottom:1px solid var(--border);padding:.75rem 3rem;transition:background .4s;}
.filter-inner{max-width:1400px;margin:0 auto;display:flex;gap:.6rem;align-items:center;flex-wrap:wrap;}
.filter-lbl{font-family:'Share Tech Mono',monospace;font-size:.56rem;color:var(--muted);letter-spacing:2px;flex-shrink:0;}
.fbtn{background:var(--card);border:1px solid var(--border);color:var(--muted);padding:.32rem .85rem;font-family:'Share Tech Mono',monospace;font-size:.58rem;letter-spacing:1px;cursor:none;transition:all .3s;white-space:nowrap;}
.fbtn:hover,.fbtn.active{border-color:var(--accent);color:var(--accent);background:rgba(0,245,160,.06);}
.search-wrap{position:relative;margin-left:auto;}
.search-inp{background:var(--card);border:1px solid var(--border);color:var(--text);padding:.32rem .75rem .32rem 1.9rem;font-family:'Share Tech Mono',monospace;font-size:.56rem;letter-spacing:1px;outline:none;width:140px;transition:all .3s;}
.search-inp:focus{border-color:var(--accent);width:180px;}
.search-inp::placeholder{color:var(--muted);}
.search-ico{position:absolute;left:.55rem;top:50%;transform:translateY(-50%);font-size:.6rem;color:var(--muted);pointer-events:none;}
.sort-sel{background:var(--card);border:1px solid var(--border);color:var(--muted);padding:.32rem .75rem;font-family:'Share Tech Mono',monospace;font-size:.56rem;outline:none;cursor:none;}
.sort-sel option{background:var(--card);}
.catalog-wrap{max-width:1400px;margin:0 auto;padding:2rem 3rem 5rem;}
.prod-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(245px,1fr));gap:1.5px;background:var(--border);}
.prod-card{background:var(--card);position:relative;overflow:hidden;transition:all .32s;display:flex;flex-direction:column;cursor:none;}
.prod-card:hover{background:#16161f;transform:translateY(-3px);box-shadow:0 12px 35px var(--shadow);}
[data-theme="light"] .prod-card:hover{background:#f0f4f0;}
.prod-card::before{content:'';position:absolute;top:0;left:0;width:0;height:2px;background:linear-gradient(90deg,var(--accent),var(--accent2));transition:width .4s;z-index:2;}
.prod-card:hover::before{width:100%;}
.prod-badge{position:absolute;top:.8rem;left:.8rem;z-index:3;font-family:'Share Tech Mono',monospace;font-size:.52rem;letter-spacing:2px;padding:.24rem .54rem;}
.badge-new{background:var(--accent);color:#050507;}
.badge-hot{background:var(--danger);color:#fff;}
.badge-off{background:#f5a623;color:#050507;}
.prod-img{width:100%;height:195px;position:relative;overflow:hidden;flex-shrink:0;background:var(--surface);}
.prod-img img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .55s,filter .4s;filter:brightness(.78);}
[data-theme="light"] .prod-img img{filter:brightness(.88);}
.prod-card:hover .prod-img img{transform:scale(1.07);filter:brightness(.95);}
.quick-view{position:absolute;bottom:.7rem;left:50%;transform:translateX(-50%) translateY(8px);background:rgba(5,5,7,.9);border:1px solid var(--accent);color:var(--accent);padding:.28rem .95rem;font-family:'Share Tech Mono',monospace;font-size:.55rem;letter-spacing:2px;opacity:0;transition:all .3s;white-space:nowrap;cursor:none;}
.prod-card:hover .quick-view{opacity:1;transform:translateX(-50%) translateY(0);}
.prod-info{padding:1.05rem;display:flex;flex-direction:column;gap:.38rem;flex:1;}
.prod-cat{font-family:'Share Tech Mono',monospace;font-size:.5rem;color:var(--accent);letter-spacing:3px;opacity:.7;}
.prod-name{font-family:'Bebas Neue',sans-serif;font-size:1.2rem;letter-spacing:2px;color:var(--text);line-height:1.1;}
.prod-desc{font-size:.79rem;color:var(--muted);line-height:1.62;font-weight:300;flex:1;}
.prod-tags{display:flex;gap:.32rem;flex-wrap:wrap;margin-top:.28rem;}
.ptag{background:rgba(0,245,160,.07);border:1px solid rgba(0,245,160,.13);color:var(--accent);padding:.14rem .48rem;font-family:'Share Tech Mono',monospace;font-size:.49rem;letter-spacing:1px;}
[data-theme="light"] .ptag{background:rgba(0,140,80,.07);}
.prod-footer{padding:.85rem 1.05rem;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;background:var(--surface);}
.price-wrap{display:flex;flex-direction:column;}
.price-old{font-family:'Share Tech Mono',monospace;font-size:.56rem;color:var(--muted);text-decoration:line-through;letter-spacing:1px;}
.price{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:var(--accent);letter-spacing:1px;line-height:1;}
.btn-cart{background:var(--accent);color:#050507;border:none;padding:.48rem .95rem;font-family:'Bebas Neue',sans-serif;font-size:.85rem;letter-spacing:3px;cursor:none;transition:all .3s;white-space:nowrap;clip-path:polygon(0 0,calc(100% - 6px) 0,100% 6px,100% 100%,6px 100%,0 calc(100% - 6px));}
.btn-cart:hover{background:var(--accent2);}
.btn-cart.added{background:var(--surface);border:1px solid var(--accent);color:var(--accent);clip-path:none;padding:.46rem .95rem;}
.empty{text-align:center;padding:5rem 2rem;grid-column:1/-1;}
.empty-ico{font-size:3rem;margin-bottom:1rem;display:block;}
.empty-txt{font-family:'Share Tech Mono',monospace;font-size:.66rem;color:var(--muted);letter-spacing:2px;}
.cart-overlay{position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:400;opacity:0;pointer-events:none;transition:opacity .3s;}
.cart-overlay.open{opacity:1;pointer-events:all;}
.cart-panel{position:fixed;top:0;right:0;height:100vh;width:min(400px,100vw);background:var(--surface);border-left:1px solid var(--border);z-index:401;transform:translateX(100%);transition:transform .35s ease;display:flex;flex-direction:column;}
.cart-panel.open{transform:translateX(0);}
.cart-hdr{padding:1.3rem;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-shrink:0;}
.cart-title{font-family:'Bebas Neue',sans-serif;font-size:1.45rem;letter-spacing:4px;background:linear-gradient(90deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.cart-close{background:transparent;border:1px solid var(--border);color:var(--muted);width:28px;height:28px;cursor:none;display:flex;align-items:center;justify-content:center;transition:all .3s;}
.cart-close:hover{border-color:var(--danger);color:var(--danger);}
.cart-items{flex:1;overflow-y:auto;padding:1rem;}
.cart-empty{text-align:center;padding:3rem 1rem;}
.cart-empty-ico{font-size:2.5rem;margin-bottom:.7rem;display:block;}
.cart-empty-txt{font-family:'Share Tech Mono',monospace;font-size:.6rem;color:var(--muted);letter-spacing:2px;}
.citem{display:flex;gap:.85rem;align-items:center;padding:.85rem;background:var(--card);border:1px solid var(--border);margin-bottom:.6rem;}
.citem-img{width:48px;height:48px;object-fit:cover;flex-shrink:0;background:var(--surface);}
.citem-info{flex:1;min-width:0;}
.citem-name{font-family:'Bebas Neue',sans-serif;font-size:.95rem;letter-spacing:2px;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.citem-price{font-family:'Share Tech Mono',monospace;font-size:.63rem;color:var(--accent);letter-spacing:1px;}
.citem-ctrl{display:flex;align-items:center;gap:.4rem;margin-top:.28rem;}
.qty-btn{background:var(--surface);border:1px solid var(--border);color:var(--text);width:21px;height:21px;cursor:none;font-size:.8rem;display:flex;align-items:center;justify-content:center;transition:all .3s;}
.qty-btn:hover{border-color:var(--accent);color:var(--accent);}
.qty-num{font-family:'Share Tech Mono',monospace;font-size:.63rem;min-width:16px;text-align:center;}
.citem-del{background:transparent;border:none;color:var(--muted);cursor:none;font-size:.78rem;margin-left:auto;transition:color .3s;}
.citem-del:hover{color:var(--danger);}
.cart-footer{padding:1rem;border-top:1px solid var(--border);flex-shrink:0;}
.cart-summary{display:flex;flex-direction:column;gap:.42rem;margin-bottom:1rem;}
.sum-row{display:flex;justify-content:space-between;}
.sum-lbl{font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);letter-spacing:1px;}
.sum-val{font-family:'Share Tech Mono',monospace;font-size:.64rem;color:var(--text);}
.sum-div{height:1px;background:var(--border);margin:.3rem 0;}
.sum-total .sum-val{font-family:'Bebas Neue',sans-serif;font-size:1.45rem;color:var(--accent);}
.btn-checkout{width:100%;background:var(--accent);color:#050507;border:none;padding:.9rem;font-family:'Bebas Neue',sans-serif;font-size:1.1rem;letter-spacing:4px;cursor:none;transition:all .3s;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,10px 100%,0 calc(100% - 10px));}
.btn-checkout:hover{background:var(--accent2);}
.btn-checkout:disabled{opacity:.4;}
.btn-clr{width:100%;background:transparent;border:1px solid var(--border);color:var(--muted);padding:.52rem;font-family:'Share Tech Mono',monospace;font-size:.56rem;letter-spacing:2px;cursor:none;transition:all .3s;margin-top:.55rem;}
.btn-clr:hover{border-color:var(--danger);color:var(--danger);}
.modal-ov{position:fixed;inset:0;background:rgba(0,0,0,.8);z-index:500;opacity:0;pointer-events:none;transition:opacity .3s;display:flex;align-items:center;justify-content:center;padding:1rem;}
.modal-ov.open{opacity:1;pointer-events:all;}
.modal-box{background:var(--card);border:1px solid var(--border);max-width:540px;width:100%;max-height:90vh;overflow-y:auto;position:relative;animation:mop .3s ease;}
@keyframes mop{from{transform:scale(.95);opacity:0;}to{transform:scale(1);opacity:1;}}
.modal-box::before,.modal-box::after{content:'';position:absolute;width:14px;height:14px;border-color:var(--accent);border-style:solid;}
.modal-box::before{top:-1px;left:-1px;border-width:2px 0 0 2px;}
.modal-box::after{bottom:-1px;right:-1px;border-width:0 2px 2px 0;}
.modal-img{width:100%;height:210px;object-fit:cover;display:block;border-bottom:1px solid var(--border);}
.modal-body{padding:1.7rem;}
.modal-cat{font-family:'Share Tech Mono',monospace;font-size:.56rem;color:var(--accent);letter-spacing:3px;margin-bottom:.4rem;}
.modal-name{font-family:'Bebas Neue',sans-serif;font-size:1.9rem;letter-spacing:3px;color:var(--text);margin-bottom:.6rem;line-height:1;}
.modal-desc{color:var(--muted);font-size:.9rem;line-height:1.8;font-weight:300;margin-bottom:1rem;}
.modal-foot{display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;}
.modal-price{font-family:'Bebas Neue',sans-serif;font-size:1.85rem;color:var(--accent);}
.modal-close{position:absolute;top:.8rem;right:.8rem;background:var(--surface);border:1px solid var(--border);color:var(--muted);width:27px;height:27px;cursor:none;display:flex;align-items:center;justify-content:center;transition:all .3s;}
.modal-close:hover{border-color:var(--danger);color:var(--danger);}
.toast{position:fixed;bottom:2rem;left:50%;transform:translateX(-50%) translateY(20px);background:var(--accent);color:#050507;padding:.62rem 1.5rem;font-family:'Bebas Neue',sans-serif;font-size:.92rem;letter-spacing:3px;z-index:700;opacity:0;transition:all .35s;white-space:nowrap;}
.toast.show{opacity:1;transform:translateX(-50%) translateY(0);}
.ia-promo{background:linear-gradient(90deg,rgba(0,245,160,.08),rgba(0,212,255,.06));border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:.75rem 3rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;}
.ia-promo-txt{font-family:'Share Tech Mono',monospace;font-size:.62rem;color:var(--muted);letter-spacing:1.5px;}
.ia-promo-txt strong{color:var(--accent);}
.ia-promo-btn{background:transparent;border:1px solid var(--accent);color:var(--accent);padding:.35rem 1rem;font-family:'Bebas Neue',sans-serif;font-size:.85rem;letter-spacing:3px;text-decoration:none;transition:all .3s;white-space:nowrap;}
.ia-promo-btn:hover{background:var(--accent);color:var(--bg);}
CSS);
?>
<nav>
  <div class="nav-logo"><a href="index.php"><img src="logo.png" alt="Ailhetics" onerror="this.outerHTML='<span style=\'font-family:Bebas Neue,sans-serif;font-size:1.4rem;color:var(--accent);letter-spacing:3px;\'>AILHETICS</span>'"></a></div>
  <div class="nav-right">
    <a href="index.php" class="nav-link">INICIO</a>
    <a href="catalogo.php" class="nav-link active">CATÁLOGO</a>
    <?php if ($isLogged): ?>
      <a href="chat.php" class="nav-link">CHAT IA</a>
      <span class="nav-user">◈ <?= htmlspecialchars(strtoupper($usuario)) ?></span>
      <a href="logout.php" class="nav-link" style="color:var(--danger);">SALIR</a>
    <?php else: ?>
      <a href="login.php" class="nav-link" style="color:var(--accent);border:1px solid var(--accent);padding:.35rem .9rem;">CHAT IA →</a>
    <?php endif; ?>
    <div class="toggle-wrap">
      <span class="toggle-lbl" id="tLbl">OSCURO</span>
      <button class="theme-btn" onclick="toggleTheme()"></button>
    </div>
    <button class="cart-btn" onclick="openCart()">
      🛒 CARRITO <span class="cart-badge" id="cartBadge">0</span>
    </button>
  </div>
</nav>

<?php if (!$isLogged): ?>
<div class="ia-promo" style="margin-top:68px;">
  <div class="ia-promo-txt">⚡ <strong>¿NECESITAS ASESORÍA?</strong> — Nuestro Chat IA te ayuda a elegir el equipamiento ideal para tu objetivo</div>
  <a href="login.php" class="ia-promo-btn">PROBAR CHAT IA GRATIS →</a>
</div>
<?php endif; ?>

<div class="cat-hero">
  <div class="cat-hero-inner">
    <div>
      <div class="cat-tag">// AILHETICS — SANTANDER, COLOMBIA</div>
      <div class="cat-title">CATÁLOGO<br><span>DE PRODUCTOS</span></div>
    </div>
    <div class="cat-count" id="catCount">33 PRODUCTOS</div>
  </div>
</div>

<div class="filter-bar">
  <div class="filter-inner">
    <span class="filter-lbl">FILTRAR:</span>
    <button class="fbtn active" onclick="filterCat('all',this)">TODOS</button>
    <button class="fbtn" onclick="filterCat('mancuernas',this)">🏋️ MANCUERNAS</button>
    <button class="fbtn" onclick="filterCat('balones',this)">⚽ BALONES</button>
    <button class="fbtn" onclick="filterCat('accesorios',this)">🎽 ACCESORIOS</button>
    <button class="fbtn" onclick="filterCat('suplementos',this)">👟 SUPL. Y CALZADO</button>
    <button class="fbtn" onclick="filterCat('ropa',this)">👕 ROPA DEP.</button>
    <div class="search-wrap">
      <span class="search-ico">🔍</span>
      <input class="search-inp" id="srch" placeholder="BUSCAR..." oninput="doSearch(this.value)">
    </div>
    <select class="sort-sel" onchange="doSort(this.value)">
      <option value="">ORDENAR</option>
      <option value="pa">PRECIO ↑</option>
      <option value="pd">PRECIO ↓</option>
      <option value="na">NOMBRE A-Z</option>
    </select>
  </div>
</div>

<div class="catalog-wrap"><div class="prod-grid" id="grid"></div></div>

<div class="cart-overlay" id="cartOv" onclick="closeCart()"></div>
<div class="cart-panel" id="cartPanel">
  <div class="cart-hdr">
    <div class="cart-title">TU CARRITO</div>
    <button class="cart-close" onclick="closeCart()">✕</button>
  </div>
  <div class="cart-items" id="cartItems"></div>
  <div class="cart-footer">
    <div class="cart-summary" id="cartSum"></div>
    <button class="btn-checkout" id="btnCO" onclick="doCheckout()" disabled>PAGAR ▸</button>
    <button class="btn-clr" onclick="clearCart()">VACIAR CARRITO</button>
  </div>
</div>

<div class="modal-ov" id="modalOv" onclick="closeModalOv(event)">
  <div class="modal-box"><button class="modal-close" onclick="closeModal()">✕</button><div id="modalContent"></div></div>
</div>

<div class="toast" id="toast"></div>

<script>
<?= sharedJS() ?>
var P=[
  // ── MANCUERNAS ──────────────────────────────────────────────
  {id:1,cat:'mancuernas',name:'Mancuerna 2.5 kg',img:'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=480&q=80',desc:'Mancuerna hexagonal de hierro macizo 2.5kg. Ideal para rehabilitación y principiantes.',price:53000,old:null,badge:null,tags:['2.5KG','HIERRO','HEX']},
  {id:2,cat:'mancuernas',name:'Mancuerna 5 kg',img:'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=480&q=80',desc:'Mancuerna hexagonal de hierro macizo 5kg.',price:78000,old:null,badge:null,tags:['5KG','HIERRO','HEX']},
  {id:3,cat:'mancuernas',name:'Mancuerna 7.5 kg',img:'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=480&q=80',desc:'Mancuerna hexagonal de hierro macizo 7.5kg.',price:105000,old:null,badge:null,tags:['7.5KG','HIERRO','HEX']},
  {id:4,cat:'mancuernas',name:'Mancuerna 10 kg',img:'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=480&q=80',desc:'Mancuerna hexagonal de hierro macizo 10kg.',price:132000,old:null,badge:null,tags:['10KG','HIERRO','HEX']},
  {id:5,cat:'mancuernas',name:'Mancuerna 15 kg',img:'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=480&q=80',desc:'Mancuerna hexagonal de hierro macizo 15kg.',price:185000,old:null,badge:null,tags:['15KG','HIERRO','HEX']},
  {id:6,cat:'mancuernas',name:'Mancuerna 17.5 kg',img:'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=480&q=80',desc:'Mancuerna hexagonal de hierro macizo 17.5kg.',price:210000,old:null,badge:null,tags:['17.5KG','HIERRO','HEX']},
  // ── BALONES Y EQUIPAMIENTO ───────────────────────────────────
  {id:7,cat:'balones',name:'Balón de Yoga',img:'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=480&q=80',desc:'Balón de yoga anti-explosión. Ideal para pilates, estiramiento y ejercicio funcional.',price:128500,old:null,badge:'new',tags:['ANTI-EXP.','YOGA','PILATES']},
  {id:8,cat:'balones',name:'Balón de Volleyball',img:'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?w=480&q=80',desc:'Balón de volleyball oficial laminado. Talla 5.',price:115000,old:null,badge:null,tags:['TALLA 5','LAMINADO','OFICIAL']},
  {id:9,cat:'balones',name:'Balón de Baloncesto',img:'https://images.unsplash.com/photo-1546519638-68e109498ffc?w=480&q=80',desc:'Balón de baloncesto caucho y nylon. Talla 7.',price:155000,old:null,badge:null,tags:['TALLA 7','CAUCHO','INDOOR']},
  {id:10,cat:'balones',name:'Balón de Fútbol',img:'https://images.unsplash.com/photo-1614632537423-1e6c2e7e0aab?w=480&q=80',desc:'Balón de fútbol termosellado. Talla 5.',price:135000,old:null,badge:null,tags:['TALLA 5','TERMOSELL.','CÉSPED']},
  {id:11,cat:'balones',name:'Pelotas de Tennis',img:'https://images.unsplash.com/photo-1622279457486-62dcc4a431d6?w=480&q=80',desc:'Tubo x3 pelotas de tennis presurizado. Uso en cancha dura.',price:17000,old:null,badge:null,tags:['X3','PRESURIZADO','CANCHA']},
  // ── ACCESORIOS Y PROTECCIÓN ──────────────────────────────────
  {id:12,cat:'accesorios',name:'Bandas Elásticas',img:'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=480&q=80',desc:'Set de bandas elásticas de resistencia progresiva. 5 niveles de tensión.',price:84000,old:null,badge:'new',tags:['SET X5','PROGRESIVO','LÁTEX']},
  {id:13,cat:'accesorios',name:'Guantes de Boxeo',img:'https://images.unsplash.com/photo-1584464491033-06628f3a6b7b?w=480&q=80',desc:'Guantes de boxeo cuero sintético relleno gel. 10oz.',price:116000,old:null,badge:null,tags:['10OZ','GEL','CUERO SIN.']},
  {id:14,cat:'accesorios',name:'Cuerda de Saltar',img:'https://images.unsplash.com/photo-1601422407692-ec4eeec1d9b3?w=480&q=80',desc:'Cuerda de saltar speed con rodamientos de precisión y mangos ergonómicos.',price:70000,old:null,badge:null,tags:['SPEED','RODAM.','ERGONÓM.']},
  {id:15,cat:'accesorios',name:'Kit Ejercitador Mano/Muñeca',img:'https://images.unsplash.com/photo-1574680096145-d05b474e2155?w=480&q=80',desc:'Kit completo para fortalecer mano, muñeca y antebrazo. Incluye 3 piezas.',price:119000,old:null,badge:null,tags:['KIT X3','MUÑECA','AGARRE']},
  {id:16,cat:'accesorios',name:'Muñequeras',img:'https://images.unsplash.com/photo-1574680178050-55c6a6a96e0a?w=480&q=80',desc:'Par de muñequeras de algodón elástico con soporte de velcro.',price:32000,old:null,badge:null,tags:['PAR','VELCRO','ALGODÓN']},
  {id:17,cat:'accesorios',name:'Straps',img:'https://images.unsplash.com/photo-1574680178050-55c6a6a96e0a?w=480&q=80',desc:'Par de straps de algodón reforzado 60cm para levantamiento.',price:38000,old:null,badge:null,tags:['60CM','PAR','REFORZADO']},
  {id:18,cat:'accesorios',name:'Rodilleras',img:'https://images.unsplash.com/photo-1598550880863-4e8aa3d0edb4?w=480&q=80',desc:'Par de rodilleras de neopreno 7mm con compresión graduada.',price:55000,old:null,badge:null,tags:['7MM','PAR','NEOPRENO']},
  {id:19,cat:'accesorios',name:'Faja de Ejercicio',img:'https://images.unsplash.com/photo-1534258936925-c58bed479fcb?w=480&q=80',desc:'Faja lumbar de neopreno 6" con cierre de velcro ajustable.',price:142000,old:null,badge:null,tags:['6"','NEOPRENO','LUMBAR']},
  {id:20,cat:'accesorios',name:'Termo de Agua',img:'https://images.unsplash.com/photo-1570194065650-d99fb4bedf0a?w=480&q=80',desc:'Termo deportivo 750ml acero inoxidable. Mantiene frío 24h / caliente 12h.',price:91000,old:null,badge:null,tags:['750ML','ACERO','24H FRÍO']},
  // ── SUPLEMENTOS Y CALZADO ────────────────────────────────────
  {id:21,cat:'suplementos',name:'Creatina Monohidratada',img:'https://images.unsplash.com/photo-1553531580-2b80f1cd8a3a?w=480&q=80',desc:'Creatina monohidratada grado farmacéutico 99.9% pureza. 300g / 60 servicios.',price:150000,old:null,badge:'hot',tags:['99.9%','300G','60 SERV']},
  {id:22,cat:'suplementos',name:'Zapato Deportivo Hombre',img:'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=480&q=80',desc:'Zapatilla deportiva hombre con amortiguación EVA y suela antideslizante.',price:179000,old:null,badge:null,tags:['HOMBRE','EVA','ANTIDESL.']},
  {id:23,cat:'suplementos',name:'Zapato Deportivo Mujer',img:'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=480&q=80',desc:'Zapatilla deportiva mujer liviana con plantilla anatómica.',price:166000,old:null,badge:null,tags:['MUJER','LIVIANA','ANATÓMICA']},
  // ── ROPA DEPORTIVA ───────────────────────────────────────────
  {id:24,cat:'ropa',name:'Camiseta Dep. Hombre',img:'https://images.unsplash.com/photo-1562183241-840b8af0721e?w=480&q=80',desc:'Camiseta deportiva hombre dry-fit de secado rápido. Tallas S-XXL.',price:142000,old:null,badge:null,tags:['HOMBRE','DRY-FIT','S-XXL']},
  {id:25,cat:'ropa',name:'Camiseta Dep. Mujer',img:'https://images.unsplash.com/photo-1503342394128-c104d54dba01?w=480&q=80',desc:'Camiseta deportiva mujer dry-fit con corte entallado. Tallas XS-XL.',price:129000,old:null,badge:null,tags:['MUJER','DRY-FIT','XS-XL']},
  {id:26,cat:'ropa',name:'Camisilla Dep. Hombre',img:'https://images.unsplash.com/photo-1539185441755-769473a23570?w=480&q=80',desc:'Camisilla deportiva hombre sin mangas, tela transpirable.',price:115000,old:null,badge:null,tags:['HOMBRE','SIN MANGA','TRANSPIRABLE']},
  {id:27,cat:'ropa',name:'Camisilla Dep. Mujer',img:'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=480&q=80',desc:'Camisilla deportiva mujer sin mangas con tela de compresión.',price:102000,old:null,badge:null,tags:['MUJER','SIN MANGA','COMPRESIÓN']},
  {id:28,cat:'ropa',name:'Sudadera Dep. Hombre',img:'https://images.unsplash.com/photo-1598289431512-b97b0917affc?w=480&q=80',desc:'Sudadera deportiva hombre conjunto completo fleece.',price:241000,old:null,badge:'new',tags:['HOMBRE','FLEECE','CONJUNTO']},
  {id:29,cat:'ropa',name:'Sudadera Dep. Mujer',img:'https://images.unsplash.com/photo-1556906781-9a412961a1a5?w=480&q=80',desc:'Sudadera deportiva mujer conjunto completo fleece.',price:228000,old:null,badge:'new',tags:['MUJER','FLEECE','CONJUNTO']},
  {id:30,cat:'ropa',name:'Pantaloneta Dep. Hombre',img:'https://images.unsplash.com/photo-1539185441755-769473a23570?w=480&q=80',desc:'Pantaloneta deportiva hombre con bolsillo lateral y cordón ajustable.',price:155000,old:null,badge:null,tags:['HOMBRE','BOLSILLO','AJUSTABLE']},
  {id:31,cat:'ropa',name:'Pantaloneta Dep. Mujer',img:'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=480&q=80',desc:'Pantaloneta deportiva mujer con corte entallado y malla interior.',price:142000,old:null,badge:null,tags:['MUJER','ENTALLADA','MALLA']},
  {id:32,cat:'ropa',name:'Medias Dep. Hombre',img:'https://images.unsplash.com/photo-1562183241-840b8af0721e?w=480&q=80',desc:'Par de medias deportivas hombre con compresión en arco y talón reforzado.',price:32000,old:null,badge:null,tags:['HOMBRE','PAR','COMPRESIÓN']},
  {id:33,cat:'ropa',name:'Medias Dep. Mujer',img:'https://images.unsplash.com/photo-1503342394128-c104d54dba01?w=480&q=80',desc:'Par de medias deportivas mujer con compresión y diseño sin costura.',price:29000,old:null,badge:null,tags:['MUJER','PAR','SIN COSTURA']},
];

var cart={},curCat='all',curSearch='',curSort='';

function fmt(n){return'$ '+n.toLocaleString('es-CO');}
function toast(msg){var t=document.getElementById('toast');t.textContent=msg;t.classList.add('show');setTimeout(function(){t.classList.remove('show');},2200);}

function renderGrid(){
  var data=P.filter(function(p){
    var mc=curCat==='all'||p.cat===curCat;
    var ms=!curSearch||(p.name+p.desc).toLowerCase().includes(curSearch.toLowerCase());
    return mc&&ms;
  });
  if(curSort==='pa')data.sort(function(a,b){return a.price-b.price;});
  else if(curSort==='pd')data.sort(function(a,b){return b.price-a.price;});
  else if(curSort==='na')data.sort(function(a,b){return a.name.localeCompare(b.name);});
  document.getElementById('catCount').textContent=data.length+' PRODUCTOS';
  var g=document.getElementById('grid');
  if(!data.length){g.innerHTML='<div class="empty"><span class="empty-ico">🔍</span><div class="empty-txt">SIN RESULTADOS</div></div>';return;}
  g.innerHTML=data.map(function(p){
    var b=p.badge?'<span class="prod-badge badge-'+p.badge+'">'+(p.badge==='new'?'NUEVO':p.badge==='hot'?'🔥 TOP':'OFERTA')+'</span>':'';
    var o=p.old?'<div class="price-old">'+fmt(p.old)+'</div>':'';
    var tags=(p.tags||[]).map(function(t){return'<span class="ptag">'+t+'</span>';}).join('');
    var added=cart[p.id]?'added':'';
    return '<div class="prod-card">'+b+'<div class="prod-img"><img src="'+p.img+'" alt="'+p.name+'" loading="lazy"><span class="quick-view" onclick="openModal('+p.id+')">VER DETALLE</span></div><div class="prod-info"><div class="prod-cat">// '+p.cat.toUpperCase()+'</div><div class="prod-name">'+p.name+'</div><div class="prod-desc">'+p.desc+'</div><div class="prod-tags">'+tags+'</div></div><div class="prod-footer"><div class="price-wrap">'+o+'<div class="price">'+fmt(p.price)+'</div></div><button class="btn-cart '+added+'" id="bc'+p.id+'" onclick="addCart('+p.id+')">'+(cart[p.id]?'✓ AGREGADO':'AGREGAR')+'</button></div></div>';
  }).join('');
}

function filterCat(cat,el){curCat=cat;document.querySelectorAll('.fbtn').forEach(function(b){b.classList.remove('active');});el.classList.add('active');renderGrid();}
function doSearch(v){curSearch=v;renderGrid();}
function doSort(v){curSort=v;renderGrid();}

function addCart(id){
  var p=P.find(function(x){return x.id===id;});
  if(!p)return;
  cart[id]=(cart[id]||0)+1;
  updateCartBadge();renderGrid();
  toast('✓ '+p.name+' AGREGADO');
}
function removeCart(id){if(cart[id]){cart[id]--;if(cart[id]===0)delete cart[id];}updateCartBadge();renderCartPanel();}
function delCart(id){delete cart[id];updateCartBadge();renderCartPanel();}
function clearCart(){cart={};updateCartBadge();renderCartPanel();}
function updateCartBadge(){
  var total=Object.values(cart).reduce(function(a,b){return a+b;},0);
  var b=document.getElementById('cartBadge');b.textContent=total;
  b.classList.add('bump');setTimeout(function(){b.classList.remove('bump');},300);
}
function openCart(){document.getElementById('cartOv').classList.add('open');document.getElementById('cartPanel').classList.add('open');renderCartPanel();}
function closeCart(){document.getElementById('cartOv').classList.remove('open');document.getElementById('cartPanel').classList.remove('open');}
function renderCartPanel(){
  var ci=document.getElementById('cartItems'),cs=document.getElementById('cartSum');
  var ids=Object.keys(cart);
  if(!ids.length){ci.innerHTML='<div class="cart-empty"><span class="cart-empty-ico">🛒</span><div class="cart-empty-txt">CARRITO VACÍO</div></div>';cs.innerHTML='';document.getElementById('btnCO').disabled=true;return;}
  var sub=0;
  ci.innerHTML=ids.map(function(id){var p=P.find(function(x){return x.id==id;});if(!p)return'';sub+=p.price*cart[id];return'<div class="citem"><img class="citem-img" src="'+p.img+'" alt="'+p.name+'"><div class="citem-info"><div class="citem-name">'+p.name+'</div><div class="citem-price">'+fmt(p.price)+'</div><div class="citem-ctrl"><button class="qty-btn" onclick="removeCart('+id+')">−</button><span class="qty-num">'+cart[id]+'</span><button class="qty-btn" onclick="addCart('+id+')">+</button><button class="citem-del" onclick="delCart('+id+')">✕</button></div></div></div>';}).join('');
  var ship=sub>500000?0:15000,total=sub+ship;
  cs.innerHTML='<div class="sum-row"><span class="sum-lbl">SUBTOTAL</span><span class="sum-val">'+fmt(sub)+'</span></div><div class="sum-row"><span class="sum-lbl">ENVÍO</span><span class="sum-val">'+(ship===0?'GRATIS':fmt(ship))+'</span></div><div class="sum-div"></div><div class="sum-row sum-total"><span class="sum-lbl">TOTAL</span><span class="sum-val">'+fmt(total)+'</span></div>';
  document.getElementById('btnCO').disabled=false;
}
function doCheckout(){toast('⚙ PROCESANDO — INTEGRA MERCADOPAGO AQUÍ');}

function openModal(id){
  var p=P.find(function(x){return x.id===id;});if(!p)return;
  var tags=(p.tags||[]).map(function(t){return'<span class="ptag">'+t+'</span>';}).join('');
  document.getElementById('modalContent').innerHTML='<img class="modal-img" src="'+p.img+'" alt="'+p.name+'"><div class="modal-body"><div class="modal-cat">// '+p.cat.toUpperCase()+'</div><div class="modal-name">'+p.name+'</div><div class="modal-desc">'+p.desc+'</div><div class="prod-tags" style="margin-bottom:1rem;">'+tags+'</div><div class="modal-foot"><div class="modal-price">'+fmt(p.price)+'</div><button class="btn-cart" onclick="addCart('+id+');closeModal();">AGREGAR AL CARRITO</button></div></div>';
  document.getElementById('modalOv').classList.add('open');
}
function closeModal(){document.getElementById('modalOv').classList.remove('open');}
function closeModalOv(e){if(e.target===document.getElementById('modalOv'))closeModal();}

renderGrid();
</script>
</body></html>