<?php
// ══════════════════════════════════════════════════════════════
//  AILHETICS — chat.php  (PROTEGIDO — requiere login)
// ══════════════════════════════════════════════════════════════
require_once 'config.php';

requireLogin(); // Redirige a login.php si no está logueado

$usuario = $_SESSION['usuario'];
$nombre  = $_SESSION['nombre'] ?? $usuario;

htmlHead('Asesor IA', <<<CSS
body{height:100vh;display:flex;flex-direction:column;overflow:hidden;}
header{display:flex;align-items:center;justify-content:space-between;padding:.85rem 1.8rem;background:var(--surface);border-bottom:1px solid var(--border);flex-shrink:0;position:relative;z-index:10;transition:background .4s;}
.hd-left{display:flex;align-items:center;gap:1.25rem;}
.back-btn{font-family:'Share Tech Mono',monospace;font-size:.63rem;color:var(--muted);text-decoration:none;letter-spacing:2px;transition:color .3s;}
.back-btn:hover{color:var(--accent);}
.hd-title{display:flex;align-items:center;gap:.7rem;}
.hd-logo{height:44px;width:auto;filter:drop-shadow(0 0 10px rgba(0,245,160,.28));}
.title-txt{display:flex;flex-direction:column;}
.t-name{font-family:'Bebas Neue',sans-serif;font-size:1.05rem;letter-spacing:3px;color:var(--text);line-height:1;}
.t-status{font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--accent);letter-spacing:2px;display:flex;align-items:center;gap:.35rem;}
.sdot{width:5px;height:5px;background:var(--accent);border-radius:50%;animation:bl 2s ease infinite;}
@keyframes bl{0%,100%{opacity:1;}50%{opacity:.2;}}
.hd-right{display:flex;align-items:center;gap:.9rem;}
.uid{font-family:'Share Tech Mono',monospace;font-size:.58rem;color:var(--muted);letter-spacing:1px;}
.btn-clr{background:transparent;border:1px solid var(--border);color:var(--muted);padding:.38rem .9rem;font-family:'Share Tech Mono',monospace;font-size:.58rem;letter-spacing:2px;cursor:none;transition:all .3s;}
.btn-clr:hover{border-color:var(--danger);color:var(--danger);}
.main{display:flex;flex:1;overflow:hidden;position:relative;z-index:1;}
.sidebar{width:255px;background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;flex-shrink:0;overflow-y:auto;transition:background .4s;}
.sidebar::-webkit-scrollbar{width:3px;}.sidebar::-webkit-scrollbar-thumb{background:var(--border);}
.sb-sec{padding:1.3rem;border-bottom:1px solid var(--border);}
.sb-lbl{font-family:'Share Tech Mono',monospace;font-size:.54rem;color:var(--accent);letter-spacing:3px;margin-bottom:.9rem;display:block;}
.pform{display:flex;flex-direction:column;gap:.7rem;}
.pinp{background:var(--card);border:1px solid var(--border);color:var(--text);padding:.55rem .7rem;font-family:'Share Tech Mono',monospace;font-size:.63rem;outline:none;width:100%;transition:border-color .3s,background .4s;}
.pinp:focus{border-color:var(--accent);}
.pinp::placeholder{color:var(--muted);}
.pinp option{background:var(--card);}
.btn-save{background:var(--accent);color:#050507;border:none;padding:.55rem;font-family:'Bebas Neue',sans-serif;font-size:.88rem;letter-spacing:3px;cursor:none;transition:all .3s;width:100%;}
.btn-save:hover{background:var(--accent2);}
.qbtns{display:flex;flex-direction:column;gap:.45rem;}
.qbtn{background:var(--card);border:1px solid var(--border);color:var(--muted);padding:.55rem .7rem;font-family:'Share Tech Mono',monospace;font-size:.58rem;letter-spacing:1px;cursor:none;transition:all .3s;text-align:left;}
.qbtn:hover{border-color:var(--accent);color:var(--accent);background:rgba(0,245,160,.04);}
.chat-area{flex:1;display:flex;flex-direction:column;overflow:hidden;}
.msgs{flex:1;overflow-y:auto;padding:1.8rem;display:flex;flex-direction:column;gap:1.3rem;scroll-behavior:smooth;}
.msgs::-webkit-scrollbar{width:3px;}.msgs::-webkit-scrollbar-thumb{background:var(--border);}
.disclaimer{background:rgba(255,165,0,.07);border:1px solid rgba(255,165,0,.25);padding:.9rem 1.1rem;display:flex;gap:.75rem;align-items:flex-start;}
.disc-icon{font-size:1.1rem;flex-shrink:0;}
.disc-txt{font-family:'Share Tech Mono',monospace;font-size:.62rem;color:rgba(255,165,0,.85);letter-spacing:.5px;line-height:1.7;}
.disc-txt strong{color:rgba(255,200,0,.9);}
.welcome{text-align:center;padding:2.5rem 2rem;}
.w-icon{font-size:2.8rem;margin-bottom:.8rem;display:block;}
.w-title{font-family:'Bebas Neue',sans-serif;font-size:1.9rem;letter-spacing:4px;background:linear-gradient(90deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:.6rem;}
.w-sub{font-family:'Share Tech Mono',monospace;font-size:.66rem;color:var(--muted);letter-spacing:2px;line-height:1.85;}
.msg{display:flex;gap:.9rem;align-items:flex-start;animation:mi .3s ease forwards;}
@keyframes mi{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
.msg.user{flex-direction:row-reverse;}
.mav{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.7rem;flex-shrink:0;font-family:'Share Tech Mono',monospace;}
.mav-ai{background:linear-gradient(135deg,var(--accent),var(--accent2));color:#050507;}
.mav-u{background:var(--card);border:1px solid var(--border);color:var(--muted);}
.mcont{max-width:72%;display:flex;flex-direction:column;gap:.25rem;}
.msndr{font-family:'Share Tech Mono',monospace;font-size:.52rem;color:var(--muted);letter-spacing:2px;}
.msg.user .msndr{text-align:right;}
.mbbl{background:var(--card);border:1px solid var(--border);padding:.9rem 1.1rem;font-size:.92rem;line-height:1.78;color:var(--text);}
.msg.user .mbbl{background:rgba(0,245,160,.07);border-color:rgba(0,245,160,.2);}
.mbbl strong{color:var(--accent);font-weight:700;}
.mbbl em{color:var(--accent2);font-style:normal;font-weight:600;}
.mbbl ul{margin:.5rem 0 .5rem 1rem;}
.mbbl li{margin-bottom:.25rem;}
.mbbl .warn{background:rgba(255,165,0,.08);border-left:2px solid rgba(255,165,0,.4);padding:.5rem .75rem;margin-top:.75rem;font-size:.8rem;color:rgba(255,165,0,.8);font-family:'Share Tech Mono',monospace;letter-spacing:.5px;}
.typing-ind{display:flex;gap:.9rem;align-items:center;}
.t-dots{display:flex;gap:3px;padding:.9rem 1.1rem;background:var(--card);border:1px solid var(--border);}
.td{width:5px;height:5px;background:var(--accent);border-radius:50%;animation:td 1.2s ease infinite;}
.td:nth-child(2){animation-delay:.2s}.td:nth-child(3){animation-delay:.4s}
@keyframes td{0%,60%,100%{transform:translateY(0);opacity:.3;}30%{transform:translateY(-7px);opacity:1;}}
.input-area{padding:1.3rem 1.8rem;background:var(--surface);border-top:1px solid var(--border);flex-shrink:0;}
.inp-wrap{display:flex;gap:.9rem;align-items:flex-end;background:var(--card);border:1px solid var(--border);padding:.7rem .9rem;transition:border-color .3s;}
.inp-wrap:focus-within{border-color:var(--accent);}
.ctxt{flex:1;background:transparent;border:none;color:var(--text);font-family:'Rajdhani',sans-serif;font-size:.97rem;font-weight:400;outline:none;resize:none;min-height:24px;max-height:110px;line-height:1.5;}
.ctxt::placeholder{color:var(--muted);}
.send-btn{background:var(--accent);color:#050507;border:none;width:38px;height:38px;display:flex;align-items:center;justify-content:center;cursor:none;transition:all .3s;flex-shrink:0;font-size:.95rem;clip-path:polygon(0 0,calc(100% - 6px) 0,100% 6px,100% 100%,6px 100%,0 calc(100% - 6px));}
.send-btn:hover{background:var(--accent2);}
.send-btn:disabled{opacity:.35;}
.inp-foot{display:flex;justify-content:space-between;margin-top:.6rem;}
.inp-hint{font-family:'Share Tech Mono',monospace;font-size:.52rem;color:var(--muted);letter-spacing:1px;}
CSS);
?>
<header>
  <div class="hd-left">
    <a href="index.php" class="back-btn">← INICIO</a>
    <div class="hd-title">
      <img src="logo.png" alt="Ailhetics" class="hd-logo" onerror="this.style.display='none'">
      <div class="title-txt">
        <div class="t-name">ASESOR IA</div>
        <div class="t-status"><div class="sdot"></div>DEPORTIVO & NUTRICIONAL</div>
      </div>
    </div>
  </div>
  <div class="hd-right">
    <div class="uid">◈ <?= htmlspecialchars(strtoupper($usuario)) ?></div>
    <a href="catalogo.php" class="back-btn">🛒 CATÁLOGO</a>
    <div class="toggle-wrap">
      <span class="toggle-lbl" id="tLbl">OSCURO</span>
      <button class="theme-btn" onclick="toggleTheme()"></button>
    </div>
    <button class="btn-clr" onclick="clearChat()">LIMPIAR</button>
    <a href="logout.php" class="back-btn" style="color:var(--danger);">SALIR →</a>
  </div>
</header>

<div class="main">
  <aside class="sidebar">
    <div class="sb-sec">
      <span class="sb-lbl">// TU PERFIL</span>
      <div class="pform">
        <input type="number" class="pinp" id="pAge" placeholder="Edad (años)">
        <input type="number" class="pinp" id="pWeight" placeholder="Peso (kg)">
        <input type="number" class="pinp" id="pHeight" placeholder="Altura (cm)">
        <select class="pinp" id="pSex"><option value="">Sexo biológico</option><option value="Hombre">Hombre</option><option value="Mujer">Mujer</option></select>
        <select class="pinp" id="pGoal">
          <option value="">Objetivo principal</option>
          <option value="Ganar masa muscular (hipertrofia)">Ganar músculo</option>
          <option value="Perder grasa corporal">Perder grasa</option>
          <option value="Mejorar resistencia cardiovascular">Resistencia</option>
          <option value="Aumentar fuerza máxima">Fuerza máxima</option>
          <option value="Tonificar y mantener">Tonificar</option>
        </select>
        <select class="pinp" id="pAct">
          <option value="">Nivel de actividad</option>
          <option value="Sedentario (sin ejercicio)">Sedentario</option>
          <option value="Principiante (1-2 días/sem)">Principiante</option>
          <option value="Intermedio (3-4 días/sem)">Intermedio</option>
          <option value="Avanzado (5+ días/sem)">Avanzado</option>
          <option value="Atleta competitivo">Atleta</option>
        </select>
        <button class="btn-save" onclick="saveProfile()">GUARDAR PERFIL</button>
      </div>
    </div>
    <div class="sb-sec">
      <span class="sb-lbl">// PREGUNTAS RÁPIDAS</span>
      <div class="qbtns">
        <button class="qbtn" onclick="qp('¿Cuántas calorías debo consumir al día según mi perfil?')">🍽 Calorías diarias</button>
        <button class="qbtn" onclick="qp('Dame un plan de entrenamiento semanal detallado para mi objetivo')">💪 Plan de entrenamiento</button>
        <button class="qbtn" onclick="qp('¿Qué debo comer antes y después del entrenamiento?')">⚡ Nutrición pre/post</button>
        <button class="qbtn" onclick="qp('¿Qué suplementos me recomiendas según mis metas?')">💊 Suplementos</button>
        <button class="qbtn" onclick="qp('Dame 5 ideas de desayunos altos en proteína y fáciles de preparar')">🥚 Desayunos proteicos</button>
        <button class="qbtn" onclick="qp('¿Cómo puedo mejorar mi recuperación muscular después del entreno?')">🔄 Recuperación</button>
        <button class="qbtn" onclick="qp('¿Qué equipamiento de Ailhetics me recomiendas para mi objetivo?')">🛒 Productos Ailhetics</button>
      </div>
    </div>
  </aside>

  <div class="chat-area">
    <div class="msgs" id="msgs">
      <div class="disclaimer">
        <span class="disc-icon">⚠️</span>
        <div class="disc-txt"><strong>AVISO IMPORTANTE:</strong> Las recomendaciones son de carácter informativo y orientativo. No reemplazan la consulta con un médico, nutricionista o entrenador certificado.</div>
      </div>
      <div class="welcome" id="wlc">
        <span class="w-icon">⚡</span>
        <div class="w-title">AILHETICS AI</div>
        <div class="w-sub">ASESOR DEPORTIVO Y NUTRICIONAL PERSONAL<br>HOLA <?= htmlspecialchars(strtoupper($nombre)) ?> — GUARDA TU PERFIL Y EMPIEZA</div>
      </div>
    </div>
    <div class="input-area">
      <div class="inp-wrap">
        <textarea class="ctxt" id="ctxt" placeholder="Pregunta sobre entrenamiento, nutrición, suplementos..." rows="1" onkeydown="hKey(event)" oninput="aResize(this)"></textarea>
        <button class="send-btn" id="sendBtn" onclick="sendMsg()">▸</button>
      </div>
      <div class="inp-foot">
        <span class="inp-hint">ENTER envía · SHIFT+ENTER nueva línea</span>
        <span class="inp-hint" id="cc">0 / 600</span>
      </div>
    </div>
  </div>
</div>

<script>
<?= sharedJS() ?>

let history=[], profile={}, loading=false;
const USER_NAME = "<?= addslashes(htmlspecialchars($nombre)) ?>";

function saveProfile(){
  profile={age:v('pAge'),weight:v('pWeight'),height:v('pHeight'),sex:v('pSex'),goal:v('pGoal'),activity:v('pAct')};
  addNote(`✓ Perfil guardado: ${profile.weight||'?'}kg · ${profile.height||'?'}cm · ${profile.age||'?'} años · ${profile.goal||'Sin objetivo'}`);
}
function v(id){return document.getElementById(id).value;}
function qp(t){document.getElementById('ctxt').value=t;sendMsg();}
function hKey(e){if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();sendMsg();}}
function aResize(el){el.style.height='auto';el.style.height=Math.min(el.scrollHeight,110)+'px';document.getElementById('cc').textContent=el.value.length+' / 600';}

async function sendMsg(){
  const inp=document.getElementById('ctxt');
  const txt=inp.value.trim();
  if(!txt||loading)return;
  const wlc=document.getElementById('wlc');
  if(wlc)wlc.remove();
  addMsg('user',txt);
  inp.value='';inp.style.height='auto';
  document.getElementById('cc').textContent='0 / 600';
  history.push({role:'user',content:txt});
  const tid=showTyping();
  loading=true;document.getElementById('sendBtn').disabled=true;
 try{
    const res = await fetch('ollama.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({mensaje: txt, system: buildSystem()})
    });
    const data = await res.json();
    removeTyping(tid);
    if(data.reply){
      addMsg('ai', data.reply);
      history.push({role:'assistant', content: data.reply});
    } else {
      addMsg('ai','⚠ Error al conectar con Ollama.');
    }
  }catch(err){removeTyping(tid);addMsg('ai','⚠ Error de conexión. Intenta de nuevo.');}
  loading=false;document.getElementById('sendBtn').disabled=false;
}

function buildSystem(){
  const p=Object.keys(profile).length?`\n\nPERFIL DEL USUARIO (${USER_NAME}):\n- Edad: ${profile.age||'no indicada'} años\n- Sexo: ${profile.sex||'no indicado'}\n- Peso: ${profile.weight||'no indicado'} kg\n- Altura: ${profile.height||'no indicada'} cm\n- Objetivo: ${profile.goal||'no indicado'}\n- Actividad: ${profile.activity||'no indicada'}`:'';
  return `Eres el asesor deportivo y nutricional oficial de AILHETICS, empresa colombiana de equipamiento deportivo de alta performance ubicada en Santander, Colombia.\n\nTU ROL:\n- Dar asesoría deportiva y nutricional personalizada, detallada y basada en evidencia científica\n- Proporcionar planes de entrenamiento estructurados con ejercicios, series, repeticiones y descansos\n- Calcular necesidades calóricas, macros y recomendar alimentos específicos\n- Recomendar productos AILHETICS cuando sea relevante\n- Ser motivador, empático y profesional\n\nFORMATO:\n- Usa **negritas** para títulos y conceptos clave\n- Usa listas cuando sea apropiado\n- Sé específico con números\n- Responde siempre en español colombiano\n- Al final de respuestas sobre salud específica, agrega una nota de precaución breve\n\nIMPORTANTE: Si el usuario menciona condiciones médicas, siempre recomienda consultar un profesional.${p}`;
}

function addMsg(type,content){
  const c=document.getElementById('msgs');
  if(type==='system-note'){const d=document.createElement('div');d.style.cssText='text-align:center;font-family:"Share Tech Mono",monospace;font-size:.6rem;color:var(--accent);letter-spacing:2px;padding:.45rem;border:1px solid var(--border);background:rgba(0,245,160,.04);';d.textContent=content;c.appendChild(d);c.scrollTop=c.scrollHeight;return;}
  const isU=type==='user';
  const m=document.createElement('div');
  m.className=`msg${isU?' user':''}`;
  m.innerHTML=`<div class="mav ${isU?'mav-u':'mav-ai'}">${isU?USER_NAME.charAt(0).toUpperCase():'AI'}</div><div class="mcont"><div class="msndr">${isU?USER_NAME.toUpperCase():'AILHETICS AI'}</div><div class="mbbl">${fmt(content)}</div></div>`;
  c.appendChild(m);c.scrollTop=c.scrollHeight;
}
function addNote(t){addMsg('system-note',t);}
function fmt(t){
  let html=t.replace(/\*\*(.*?)\*\*/g,'<strong>$1</strong>').replace(/\*(.*?)\*/g,'<em>$1</em>').replace(/\n- /g,'<br>• ').replace(/\n\n/g,'<br><br>').replace(/\n/g,'<br>');
  if(/diabetes|hipertensión|embarazo|lesión|cardíaco|renal|medicament/i.test(t)){html+=`<div class="warn">⚠ Esta información es orientativa. Consulta siempre a un profesional de salud certificado.</div>`;}
  return html;
}
function showTyping(){
  const c=document.getElementById('msgs'),id='ty-'+Date.now();
  const d=document.createElement('div');d.className='typing-ind';d.id=id;
  d.innerHTML=`<div class="mav mav-ai">AI</div><div class="t-dots"><div class="td"></div><div class="td"></div><div class="td"></div></div>`;
  c.appendChild(d);c.scrollTop=c.scrollHeight;return id;
}
function removeTyping(id){const e=document.getElementById(id);if(e)e.remove();}
function clearChat(){
  history=[];
  document.getElementById('msgs').innerHTML=`<div class="disclaimer"><span class="disc-icon">⚠️</span><div class="disc-txt"><strong>AVISO IMPORTANTE:</strong> Las recomendaciones son orientativas. Consulta siempre a un profesional certificado.</div></div><div class="welcome" id="wlc"><span class="w-icon">⚡</span><div class="w-title">AILHETICS AI</div><div class="w-sub">CHAT REINICIADO — LISTO PARA ASESORARTE</div></div>`;
}

function demoReply(q){
  const ql=q.toLowerCase();
  const hasProfile=profile.weight&&profile.goal;
  if(ql.includes('calor')){
    if(hasProfile){
      const w=+profile.weight,h=+profile.height||170,a=+profile.age||30;
      const sex=profile.sex==='Mujer';
      const tmb=sex?(10*w+6.25*h-5*a-161):(10*w+6.25*h-5*a+5);
      const factores={'Sedentario (sin ejercicio)':1.2,'Principiante (1-2 días/sem)':1.375,'Intermedio (3-4 días/sem)':1.55,'Avanzado (5+ días/sem)':1.725,'Atleta competitivo':1.9};
      const fact=factores[profile.activity]||1.55;
      const tdee=Math.round(tmb*fact);
      let target=tdee,label='MANTENIMIENTO';
      if((profile.goal||'').includes('grasa')){target=tdee-400;label='DÉFICIT (-400 kcal)';}
      else if((profile.goal||'').includes('músculo')||(profile.goal||'').includes('hipertrofia')){target=tdee+300;label='SUPERÁVIT (+300 kcal)';}
      return `**Cálculo calórico personalizado** 🔢\n\n**TMB:** ${Math.round(tmb)} kcal/día\n**TDEE (gasto total):** ${tdee} kcal/día\n**Tu objetivo (${label}):** **${target} kcal/día**\n\n**Distribución de macros:**\n- 🥩 **Proteína:** ${Math.round(w*2)}g\n- 🍚 **Carbohidratos:** ${Math.round((target*0.45)/4)}g\n- 🥑 **Grasas:** ${Math.round((target*0.25)/9)}g`;
    }
    return `**Cálculo calórico** 🔢\n\nGuarda tu perfil completo para un cálculo personalizado.\n\n**Rangos generales:**\n- Perder grasa: 1,600–2,000 kcal\n- Mantenimiento: 2,000–2,500 kcal\n- Ganar músculo: 2,500–3,200 kcal`;
  }
  if(ql.includes('plan')&&(ql.includes('entrena')||ql.includes('rutina'))){
    return `**Plan 4 días — Fuerza + Hipertrofia** 💪\n\n**LUNES — Pecho + Tríceps**\n- Press banca: 4×8-10\n- Press inclinado mancuernas: 3×10-12\n- Fondos en paralelas: 3×12\n\n**MARTES — Espalda + Bíceps**\n- Peso muerto: 4×6-8\n- Dominadas: 4×8-10\n- Remo con barra: 3×10\n\n**JUEVES — Piernas**\n- Sentadilla: 4×8-10\n- Prensa: 3×12\n- Curl femoral: 3×12\n\n**VIERNES — Hombros + Core**\n- Press militar: 4×10\n- Elevaciones laterales: 3×15\n- Plancha: 3×45seg`;
  }
  if(ql.includes('suplemento')||ql.includes('proteína')||ql.includes('proteina')){
    return `**Stack de suplementos** 💊\n\n**Esenciales:**\n- **Whey Protein:** 1-2 scoop/día post-entreno\n- **Creatina Monohidratada:** 5g/día\n- **Multivitamínico:** Vitamina D y Zinc\n\n**Disponibles en Ailhetics** 🛒`;
  }
  if(ql.includes('desayuno')){
    return `**5 desayunos altos en proteína** 🥚\n\n**1. Power Bowl (35g proteína)**\n4 huevos + 100g avena + 1 scoop whey\n\n**2. Tostadas proteicas (28g proteína)**\nPan integral + 2 huevos + queso cottage + aguacate\n\n**3. Batido de fuerza (40g proteína)**\n2 scoop whey + banano + 50g avena + leche\n\n**4. Arepas proteicas (30g proteína)**\n2 arepas + pechuga desmenuzada + 2 huevos`;
  }
  if(ql.includes('recuper')){
    return `**Optimiza tu recuperación** 🔄\n\n**Sueño (factor #1):** 7-9 horas\n**Nutrición post-entreno:** Proteína en 30-60 min\n**Técnicas:**\n- Foam roller: 10-15 min\n- Stretching estático: 10 min\n**Suplementos:** Magnesio, Glutamina, Omega-3`;
  }
  return `**Asesor Ailhetics** ⚡\n\nPuedo ayudarte con:\n- 🏋️ Planes de entrenamiento\n- 🥗 Cálculo de calorías y macros\n- 💊 Recomendaciones de suplementos\n- ⚡ Nutrición pre/post entreno\n- 🛒 Productos Ailhetics\n\nActiva la **API Key de Anthropic** en chat.php para respuestas IA completas.`;
}
</script>
</body></html>
