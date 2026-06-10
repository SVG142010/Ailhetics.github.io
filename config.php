<?php
// ══════════════════════════════════════════════════════════════
//  AILHETICS — Config compartida
// ══════════════════════════════════════════════════════════════
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'Ailhetic_db');

function getDB() {
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    return $conn;
}

function isLoggedIn() {
    return isset($_SESSION['usuario']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit();
    }
}

function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: chat.php');
        exit();
    }
}

// ── CSS compartido ──
function sharedCSS() {
    return <<<CSS
[data-theme="dark"]{--bg:#050507;--surface:#0d0d12;--card:#111118;--text:#e8e8f0;--muted:#6b6b80;--border:rgba(0,245,160,.15);--nav-bg:rgba(5,5,7,.92);--grid:rgba(0,245,160,.022);--shadow:rgba(0,0,0,.5);}
[data-theme="light"]{--bg:#eff2ef;--surface:#e2e6e3;--card:#ffffff;--text:#0a0f0a;--muted:#556358;--border:rgba(0,140,80,.18);--nav-bg:rgba(239,242,239,.92);--grid:rgba(0,140,80,.055);--shadow:rgba(0,0,0,.1);}
:root{--accent:#00f5a0;--accent2:#00d4ff;--danger:#ff3c5a;}
*{margin:0;padding:0;box-sizing:border-box;}html{scroll-behavior:smooth;}
body{background:var(--bg);color:var(--text);font-family:'Rajdhani',sans-serif;cursor:none;transition:background .4s,color .4s;}
.cursor{width:10px;height:10px;background:var(--accent);border-radius:50%;position:fixed;pointer-events:none;z-index:9999;mix-blend-mode:difference;}
.cursor-ring{width:36px;height:36px;border:1px solid var(--accent);border-radius:50%;position:fixed;pointer-events:none;z-index:9998;opacity:.5;}
body::before{content:'';position:fixed;inset:0;background-image:linear-gradient(var(--grid) 1px,transparent 1px),linear-gradient(90deg,var(--grid) 1px,transparent 1px);background-size:60px 60px;pointer-events:none;z-index:0;}
::-webkit-scrollbar{width:4px;}::-webkit-scrollbar-track{background:var(--bg);}::-webkit-scrollbar-thumb{background:var(--accent);}
.toggle-wrap{display:flex;align-items:center;gap:.45rem;}
.toggle-lbl{font-family:'Share Tech Mono',monospace;font-size:.56rem;color:var(--muted);letter-spacing:1px;}
.theme-btn{background:var(--card);border:1px solid var(--border);width:38px;height:20px;border-radius:10px;cursor:none;position:relative;transition:all .3s;}
.theme-btn::after{content:'';position:absolute;top:2px;left:2px;width:14px;height:14px;border-radius:50%;background:var(--accent);transition:transform .3s;}
[data-theme="light"] .theme-btn::after{transform:translateX(16px);}
CSS;
}

function sharedJS() {
    return <<<JS
const cur=document.getElementById('cur'),curR=document.getElementById('curR');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cur.style.left=(mx-5)+'px';cur.style.top=(my-5)+'px';});
(function a(){rx+=(mx-rx)*.12;ry+=(my-ry)*.12;curR.style.left=(rx-18)+'px';curR.style.top=(ry-18)+'px';requestAnimationFrame(a);})();
function toggleTheme(){
  const h=document.documentElement,d=h.getAttribute('data-theme')==='dark';
  h.setAttribute('data-theme',d?'light':'dark');
  document.getElementById('tLbl').textContent=d?'CLARO':'OSCURO';
  localStorage.setItem('ail-theme',d?'light':'dark');
}
const sv=localStorage.getItem('ail-theme');
if(sv){document.documentElement.setAttribute('data-theme',sv);document.getElementById('tLbl').textContent=sv==='light'?'CLARO':'OSCURO';}
JS;
}

function htmlHead($title, $extraCSS = '') {
    $css = sharedCSS();
    echo <<<HTML
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AILHETICS — {$title}</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@300;400;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
<style>
{$css}
{$extraCSS}
</style>
</head>
<body>
<div class="cursor" id="cur"></div>
<div class="cursor-ring" id="curR"></div>
HTML;
}
