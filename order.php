<?php
// LikeLelo PHP order page. Converted from the original LikeViews order frontend.
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Orders | LikeLelo</title>
<style>
:root{--primary:#3498db;--body:#0b0e2a;--card:#fff;--text:#222}*{box-sizing:border-box}body{margin:0;padding:20px 16px 100px;font-family:Inter,Arial,sans-serif;background:var(--body);background-image:radial-gradient(ellipse at 20% 50%,rgba(88,40,180,.25),transparent 50%),radial-gradient(ellipse at 80% 20%,rgba(30,60,160,.3),transparent 50%);color:#fff}.container{max-width:600px;margin:0 auto;padding-top:60px}.top-header{position:fixed;top:15px;left:15px;right:15px;display:flex;justify-content:space-between;z-index:10}.logo,.wallet{background:#fff;color:#000;padding:10px 15px;border-radius:8px;text-decoration:none;font-weight:900}.wallet{background:#f1c40f;border-radius:20px}.icon{width:18px;height:18px;vertical-align:-4px}.card{background:rgba(255,255,255,.95);color:#1a1a2e;border-radius:14px;border:1.5px solid rgba(180,180,220,.35);padding:18px;margin-bottom:12px;box-shadow:0 3px 12px rgba(0,0,0,.15)}.empty{text-align:center;padding:45px 20px;font-weight:800}.empty svg{width:52px;height:52px;margin-bottom:12px;color:var(--primary)}.bottom-nav{position:fixed;bottom:0;left:0;width:100%;display:flex;background:rgb(12,15,40);z-index:20}.bottom-item{flex:1;text-align:center;color:rgba(255,255,255,.7);text-decoration:none;padding:10px 5px;font-size:13px;font-weight:bold}.bottom-item svg{display:block;margin:0 auto 4px;width:18px;height:18px;fill:currentColor}.create{background:linear-gradient(135deg,#2563eb,#3b82f6);color:#fff;border-radius:50px;margin:5px;padding:10px}.active{color:#fff}
</style></head>
<body>
<div class="top-header"><a class="logo" href="/">LikeLelo <svg class="icon" viewBox="0 0 24 24"><path fill="currentColor" d="M3 6l4 3 5-6 5 6 4-3-2 13H5L3 6z"/></svg></a><a class="wallet" href="addfunds.php"><svg class="icon" viewBox="0 0 24 24"><path fill="currentColor" d="M3 6.5A3.5 3.5 0 016.5 3H20v5h-3.5a4.5 4.5 0 000 9H20v3H6.5A3.5 3.5 0 013 16.5v-10zM20 10h-3.5a2 2 0 000 4H20v-4z"/></svg> ₹0.00</a></div>
<div class="container"><h2>My Orders</h2><div class="card empty"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M3 7l9-4 9 4v10l-9 4-9-4V7zm9 2.2L5.8 6.3 4.7 6.8 12 10l7.3-3.2-1.1-.5L12 9.2zM5 9.1v6.6l6 2.7v-6.6L5 9.1zm8 2.7v6.6l6-2.7V9.1l-6 2.7z"/></svg><div>No orders found</div><small>Your orders will appear here.</small></div></div>
<div class="bottom-nav"><a href="order.php" class="bottom-item active"><svg viewBox="0 0 24 24"><path d="M3 7l9-4 9 4v10l-9 4-9-4V7z"/></svg>My Orders</a><a href="/" class="bottom-item create"><svg viewBox="0 0 24 24"><path d="M11 5h2v6h6v2h-6v6h-2v-6H5v-2h6V5z"/></svg>Create Order</a><a href="menu.php" class="bottom-item"><svg viewBox="0 0 24 24"><path d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h16v2H4v-2z"/></svg>Menu</a></div>
</body></html>
