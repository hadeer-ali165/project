<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Confirmation</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="bubble" style="width:120px;height:120px;left:7%;"></div>
<div class="bubble" style="width:90px;height:90px;left:30%;"></div>
<div class="bubble" style="width:140px;height:140px;left:52%;"></div>
<div class="bubble" style="width:110px;height:110px;left:74%;"></div>
<div class="bubble" style="width:160px;height:160px;left:88%;"></div>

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
    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'staff'): ?>
        <a href="notifications.php" data-link>Notifications</a>
    <?php endif; ?>

    <a href="admin.php" data-link>Admin</a>
  </nav>
  <button class="lang-toggle" aria-label="Toggle language">عربي</button>
</header>


<main class="page center">
  <div class="card" style="max-width:520px;margin:0 auto">
    <div style="width:100px;height:100px;border-radius:50%;border:5px solid var(--accent);margin:8px auto 14px;background:transparent;display:flex;align-items:center;justify-content:center;">
      <div style="width:44px;height:24px;border-left:4px solid var(--accent);border-bottom:4px solid var(--accent);transform:rotate(-45deg);"></div>
    </div>
    <h2 id="title">Order Confirmed!</h2>
    <p class="lead" id="msg">Your order has been placed successfully. Thank you for using Café.</p>
    <div style="display:flex;gap:12px;justify-content:center;">
      <button class="btn" onclick="location.href='status.html'">Track Order</button>
      <button class="btn muted" onclick="location.href='cafeteria.html'">Back to Cafeterias</button>
    </div>
  </div>
</main>

<script src="js/main.js"></script>
<script>document.querySelector('.lang-toggle').addEventListener('click', function(){ window.CafeLang.toggle(); });</script>
</body>
</html>
