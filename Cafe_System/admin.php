<?php
include '../includes/auth.php';

session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Admin</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="bubble" style="width:120px;height:120px;left:8%;"></div>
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
  </nav>
  <button class="lang-toggle" aria-label="Toggle language">عربي</button>
</header>


<main class="page">
  <div class="card">
    <h2>Admin Dashboard</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-top:12px;">
      <div class="card"><strong>Users</strong><p class="small">Manage users, approve or block</p></div>
      <div class="card"><strong>Cafeterias</strong><p class="small">Manage cafeterias and menus</p></div>
      <div class="card"><strong>Orders</strong><p class="small">View & update order statuses</p></div>
      <div class="card"><strong>Stats</strong><p class="small">System metrics</p></div>
    </div>
  </div>
</main>

<script src="js/main.js"></script>
<script>document.querySelector('.lang-toggle').addEventListener('click', function(){ window.CafeLang.toggle(); });</script>
</body>
</html>
