<?php
include '../includes/auth.php'; // هذا كافي لإدارة الجلسة والتحقق من تسجيل الدخول
include '../db.php';

// تنفيذ تسجيل الخروج
if(isset($_POST['logoutBtn'])){
    session_unset();
    session_destroy();
    header("Location: ./index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);

$balance = ($user['role'] === 'student') ? $user['balance'] : 0;


// تنفيذ تسجيل الخروج
if(isset($_POST['logoutBtn'])){
    session_unset();
    session_destroy();
    header("Location: ./index.php"); // رجوع للصفحة الرئيسية
    exit;
}


include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);

$balance = ($user['role'] === 'student') ? $user['balance'] : 0;
?>


<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Profile</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="bubble" style="width:120px;height:120px;left:11%;"></div>
<div class="bubble" style="width:90px;height:90px;left:34%;"></div>
<div class="bubble" style="width:140px;height:140px;left:56%;"></div>
<div class="bubble" style="width:110px;height:110px;left:76%;"></div>
<div class="bubble" style="width:160px;height:160px;left:92%;"></div>

<header class="navbar" role="navigation" aria-label="Main navigation">
  <div style="display:flex;align-items:center;gap:10px;">
    <div class="logo-circle" aria-hidden="true">
      <img src="assets/8588a576-da54-4120-9437-2ff89d7489e5.jfif" alt="" style="width:40px;height:40px;border-radius:50%">
    </div>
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

<main class="page center">
  <div class="card" style="max-width:520px;">
    <div style="display:flex;gap:12px;align-items:center;justify-content:center;">
      <div style="width:96px;height:96px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;color:#fff;font-size:36px;">👩</div>
    </div>
    <h2 id="name"><?= htmlspecialchars($user['name']) ?></h2>
    <p class="small" id="role"><?= ucfirst($user['role']) ?></p>
    <div style="margin-top:12px;">
      <div style="text-align:left"><label>Email</label><input id="email" value="<?= htmlspecialchars($user['email']) ?>"></div>
      <div style="text-align:left"><label>University ID</label><input id="uid" value="<?= htmlspecialchars($user['university_id']) ?>"></div>
      <div style="text-align:left"><label>Total Orders</label><input id="orders" value="<?= $totalOrders ?>" disabled></div>
      <div class="balance" style="margin-top:12px;">Balance: <strong id="bal">$<?= $balance ?></strong></div>
      <div style="display:flex;gap:10px;margin-top:12px;justify-content:center;">
        <button class="btn" id="saveBtn">Save Changes</button>
        <form method="POST" style="display:inline;">
          <button class="btn muted" name="logoutBtn">Logout</button>
        </form>
      </div>
    </div>
  </div>
</main>



<script src="js/main.js"></script>
<script>
document.querySelector('.lang-toggle').addEventListener('click', function(){ window.CafeLang.toggle(); });
document.getElementById('saveBtn').addEventListener('click', function(){ alert('Profile saved (demo).'); });
</script>
</body>
</html>

