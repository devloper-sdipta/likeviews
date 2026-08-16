<?php
// LikeLelo PHP page. Converted from the original HTML frontend.
// Existing HTML/CSS/JS behavior and color palette are preserved.
?>
<!DOCTYPE html>
<html lang="en" translate="no" class="notranslate">
<head>
<title>
    Menu | likeleo.in</title>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta http-equiv="Content-Language" content="en">
  <meta name="google" content="notranslate">
  
  <!-- DYNAMIC FAVICON -->
  <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/1828/1828884.png" type="image/x-icon">
  
  <!-- PWA -->
  <link rel="manifest" href="/manifest_gen.php">
  <meta name="theme-color" content="#ffffff">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <link rel="apple-touch-icon" href="https://cdn-icons-png.flaticon.com/512/1828/1828884.png">
  
  <link rel="dns-prefetch" href="https://fonts.googleapis.com">
  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style id="likelelo-theme">
    :root{--primary-bg:#3498db;--primary-text:#fff;--card-bg:#fff;--text-color:#222;--border-color:#e0e0e0;--hover-bg:#f8f9fa;--icon-color:#000;--body-bg:#0b0e2a;--logo-text-color:#000;--logo-bg-color:#fff;--logo-font:monospace;--logo-weight:900}
    .dark-theme{--primary-bg:#2980b9;--primary-text:#fff;--card-bg:#1e2240;--text-color:#ecf0f1;--border-color:#3a3f6a;--hover-bg:#2a2f55;--icon-color:#fff;--body-bg:#060818}
    html{overflow-x:hidden}*{box-sizing:border-box}body{font-family:'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;margin:0;padding:20px 16px 100px;min-height:calc(100vh + 1px);text-align:center;position:relative;overflow-x:hidden;background:var(--body-bg);background-image:radial-gradient(ellipse at 20% 50%,rgba(88,40,180,.25) 0%,transparent 50%),radial-gradient(ellipse at 80% 20%,rgba(30,60,160,.3) 0%,transparent 50%),radial-gradient(ellipse at 50% 80%,rgba(100,20,120,.2) 0%,transparent 50%);background-attachment:fixed;color:var(--text-color);transition:background-color .3s,color .3s}
    .container{max-width:600px;margin:0 auto;padding-top:60px}.top-header{position:absolute;top:15px;left:15px;right:15px;display:flex;justify-content:space-between;align-items:center;z-index:100}.logo-text{font-size:20px;font-family:var(--logo-font);font-weight:var(--logo-weight);color:var(--logo-text-color)!important;background:var(--logo-bg-color);padding:10px 15px;border-radius:8px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 5px rgba(0,0,0,.2);text-transform:capitalize;letter-spacing:.5px}.logo-icon-svg{width:18px;height:18px;margin-left:6px;color:#f1c40f}.wallet-icon{display:flex;align-items:center;background:#f1c40f;padding:8px 15px;border-radius:20px;cursor:pointer;font-weight:bold;box-shadow:0 2px 5px rgba(0,0,0,.2);color:#333;text-decoration:none}.wallet-icon .svg-icon{width:18px;height:18px;margin-right:8px}.svg-icon{width:1em;height:1em;display:inline-block;vertical-align:-.125em;flex:none;color:currentColor;fill:currentColor}.service-btn .svg-icon{font-size:30px}.bottom-item .svg-icon{font-size:18px;width:18px;height:18px;display:block;margin:0 auto 4px}h2{color:#fff;margin-bottom:20px;font-weight:900;font-size:clamp(1.3rem,5vw,2rem)}.services{display:grid;gap:15px;max-width:min(440px,100%);margin:0 auto;width:100%}.service-btn{padding:clamp(10px,3vw,15px);border-radius:12px;font-size:clamp(20px,5vw,27px);font-weight:900;letter-spacing:-.01em;cursor:pointer;border:1.5px solid rgba(180,180,220,.35);transition:transform .2s ease,box-shadow .2s ease;display:flex;align-items:center;justify-content:space-between;gap:10px;text-decoration:none;background:rgba(255,255,255,.95);color:#1a1a2e;box-shadow:0 2px 8px rgba(80,60,160,.12),0 1px 3px rgba(0,0,0,.08),inset 0 1px 0 rgba(255,255,255,.8)}.service-btn:hover{transform:translateY(-3px);box-shadow:0 6px 20px rgba(80,60,160,.2),0 2px 6px rgba(0,0,0,.1);border-color:rgba(140,120,220,.5)}.service-btn .service-icon{font-size:clamp(25px,10vw,35px);width:50px;text-align:center;color:#000}.service-btn .service-name{flex:1;text-align:left}.service-btn:after{content:"›";font-size:30px;font-weight:bold;color:var(--primary-bg)}.bottom-nav{position:fixed;bottom:0;left:0;width:100%;display:flex;justify-content:space-around;align-items:center;background:rgb(12,15,40);border-top:1px solid rgba(100,110,180,.2);box-shadow:0 -2px 12px rgba(0,0,0,.3);z-index:1000}.bottom-item{flex:1;text-align:center;padding:10px 5px;font-size:14px;font-weight:bold;color:rgba(255,255,255,.7);text-decoration:none;transition:color .2s,background .2s}.bottom-item:hover{background:rgba(255,255,255,.05)}.bottom-item.active{color:#fff}.create-btn{background:linear-gradient(135deg,rgba(34,197,94,.85),rgba(22,163,74,.9))!important;color:#fff!important;border-radius:50px;padding:12px 18px;margin:5px;font-size:15px;box-shadow:0 4px 14px rgba(34,197,94,.35),inset 0 1px 0 rgba(255,255,255,.25);transform:translateY(-10px);border:4px solid rgb(12,15,40)}.theme-list{position:fixed;bottom:80px;right:20px;background:var(--card-bg);border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.15);padding:10px;display:none;flex-direction:column;gap:8px;z-index:2000}.theme-list.active{display:flex}.theme-option{padding:10px 15px;border-radius:6px;cursor:pointer;text-align:center;font-weight:bold}.pjax-slide-out-left{animation:slideOutLeft .2s forwards}.pjax-slide-in-right{animation:slideInRight .25s forwards}@keyframes slideOutLeft{to{transform:translateX(-60px);opacity:0}}@keyframes slideInRight{from{transform:translateX(60px);opacity:0}to{transform:translateX(0);opacity:1}}
    @media(prefers-color-scheme:light){body{background:#e0f0ff!important;background-image:radial-gradient(ellipse at 30% 30%,rgba(150,190,255,.2) 0%,transparent 50%),radial-gradient(ellipse at 70% 70%,rgba(120,170,255,.15) 0%,transparent 50%)}h2{color:#1e3a5f!important}.service-btn{background:#fff!important;color:#1a2a4a!important;border:1.5px solid #000!important}.service-btn:after{color:#2563eb!important}.bottom-nav{background:#fff!important}.bottom-item{color:rgba(30,50,100,.6)!important}.bottom-item.active{color:#2563eb!important}.create-btn{background:linear-gradient(135deg,#2563eb,#3b82f6)!important}}
    @media(prefers-color-scheme:dark){body{background:#0a0520;background-image:radial-gradient(ellipse at 15% 25%,rgba(120,60,220,.2),transparent 45%),radial-gradient(ellipse at 85% 35%,rgba(60,40,180,.18),transparent 45%),radial-gradient(ellipse at 50% 75%,rgba(140,80,200,.12),transparent 45%)}h2{color:#e8e0f8!important}.service-btn{background:rgba(255,255,255,.92)!important;color:#1a1030!important}.service-btn:after{color:#a78bfa!important}.bottom-nav{background:rgba(10,5,25,.95)!important}.create-btn{background:linear-gradient(135deg,rgba(109,40,217,.85),rgba(139,92,246,.9))!important}}
  </style>
</head>
<body>
  <div class="top-header">
    <a href="/" class="logo-text">LikeLelo <svg class="svg-icon logo-icon-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 6l4 3 5-6 5 6 4-3-2 13H5L3 6zm4 11h10l.5-3.2-2.5 1.8-3-4-3 4-2.5-1.8L7 17z"/></svg></a>
    <a href="addfunds.php" class="wallet-icon"><svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 6.5A3.5 3.5 0 016.5 3H20a1 1 0 011 1v3h-3.5a4.5 4.5 0 000 9H21v3a1 1 0 01-1 1H6.5A3.5 3.5 0 013 16.5v-10z"/><path fill="currentColor" d="M21 8h-3.5a3 3 0 000 6H21V8zm-3.5 4a1 1 0 110-2 1 1 0 010 2z"/></svg><span class="wallet-balance">₹0.00</span></a>
  </div>
  <div id="pjax-content">
    <div class="container">
      <h2>LikeLelo</h2>
      <div class="services">
        <a class="service-btn" href="/"><span class="service-icon"><svg class="svg-icon" viewBox="0 0 24 24"><path fill="currentColor" d="M3 7l9-4 9 4v10l-9 4-9-4V7zm9 2.2L5.8 6.3 4.7 6.8 12 10l7.3-3.2-1.1-.5L12 9.2zM5 9.1v6.6l6 2.7v-6.6L5 9.1zm8 2.7v6.6l6-2.7V9.1l-6 2.7z"/></svg></span><span class="service-name">Create Order</span></a>
        <a class="service-btn" href="orders.php"><span class="service-icon"><svg class="svg-icon" viewBox="0 0 24 24"><path fill="currentColor" d="M3 7l9-4 9 4v10l-9 4-9-4V7zm9 2.2L5.8 6.3 4.7 6.8 12 10l7.3-3.2-1.1-.5L12 9.2zM5 9.1v6.6l6 2.7v-6.6L5 9.1zm8 2.7v6.6l6-2.7V9.1l-6 2.7z"/></svg></span><span class="service-name">My Orders</span></a>
        <a class="service-btn" href="menu.php"><span class="service-icon"><svg class="svg-icon" viewBox="0 0 24 24"><path fill="currentColor" d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h16v2H4v-2z"/></svg></span><span class="service-name">Menu</span></a>
      </div>
    </div>
  </div>
  <div class="bottom-nav">
    <a href="order.php" class="bottom-item"><svg class="svg-icon" viewBox="0 0 24 24"><path fill="currentColor" d="M3 7l9-4 9 4v10l-9 4-9-4V7z"/></svg>My Orders</a>
    <a href="/" class="bottom-item create-btn"><svg class="svg-icon" viewBox="0 0 24 24"><path fill="currentColor" d="M11 5h2v6h6v2h-6v6h-2v-6H5v-2h6V5z"/></svg>Create Order</a>
    <a href="menu.php" class="bottom-item active"><svg class="svg-icon" viewBox="0 0 24 24"><path fill="currentColor" d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h16v2H4v-2z"/></svg>Menu</a>
  </div>
  <script>
    function setTheme(bg,text,dark){if(dark)document.body.classList.toggle('dark-theme');else{document.documentElement.style.setProperty('--primary-bg',bg);document.documentElement.style.setProperty('--primary-text',text);document.body.classList.remove('dark-theme');}}
    function syncWallet(){fetch('wallet_balance.php',{credentials:'same-origin'}).then(r=>r.ok?r.json():null).then(d=>{if(d&&d.b)document.querySelectorAll('.wallet-balance').forEach(e=>e.textContent=d.b)}).catch(()=>{});}
    setInterval(syncWallet,15000);
  </script>
</body>
</html>
