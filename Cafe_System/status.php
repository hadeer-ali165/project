<?php
include '../includes/auth.php';
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Order Status</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="bubble" style="width:120px;height:120px;left:9%;"></div>
<div class="bubble" style="width:90px;height:90px;left:33%;"></div>
<div class="bubble" style="width:140px;height:140px;left:55%;"></div>
<div class="bubble" style="width:110px;height:110px;left:75%;"></div>
<div class="bubble" style="width:160px;height:160px;left:90%;"></div>

<header class="navbar" role="navigation" aria-label="Main navigation">
  <div style="display:flex;align-items:center;gap:10px;">
    <div class="logo-circle" aria-hidden="true"><img src="assets/8588a576-da54-4120-9437-2ff89d7489e5.jfif" alt="" style="width:40px;height:40px;border-radius:50%"></div>
    <div class="brand">Café</div>
  </div>
  <nav class="nav-links" aria-label="Primary">
    <a href="index.php" data-link>Home</a>
    <a href="cafeteria.php" data-link>Cafeterias</a>
    <a href="cart.php" data-link>Cart</a>
    <a href="profile.php" data-link>Profile</a>
    <a href="rating.php" data-link>Rating</a>
    <a href="notifications.php" data-link>Notifications</a>
  </nav>
  <button class="lang-toggle" aria-label="Toggle language">عربي</button>
</header>


<main class="page center">
  <div class="card" style="max-width:720px;">
    <h2 id="title">Order Status</h2>
    <div style="margin-top:20px;display:flex;gap:12px;align-items:center;justify-content:space-between;">
      <div style="flex:1;text-align:center;">
        <div style="width:70px;height:70px;border-radius:50%;border:4px solid var(--accent);display:inline-flex;align-items:center;justify-content:center;">🕓</div>
        <div class="small" style="margin-top:8px;">Under Preparation</div>
      </div>
      <div style="flex:1;text-align:center;">
        <div style="width:70px;height:70px;border-radius:50%;border:4px solid #ddd;display:inline-flex;align-items:center;justify-content:center;">🚚</div>
        <div class="small" style="margin-top:8px;">On the Way</div>
      </div>
      <div style="flex:1;text-align:center;">
        <div style="width:70px;height:70px;border-radius:50%;border:4px solid #ddd;display:inline-flex;align-items:center;justify-content:center;">✅</div>
        <div class="small" style="margin-top:8px;">Delivered</div>
      </div>
    </div>
    <div style="margin-top:20px;text-align:center;">
      <button class="btn" id="nextBtn">Next Step</button>
    </div>
  </div>
</main>

<script src="js/main.js"></script>
<script>document.querySelector('.lang-toggle').addEventListener('click', function(){ window.CafeLang.toggle(); });
var step=1;
document.getElementById('nextBtn').addEventListener('click', function(){
  step = Math.min(3, step+1);
  if(step===2) alert('Order is on the way!');
  if(step===3) alert('Order delivered!');
});
</script>
</body>
</html>
