<?php
include '../includes/auth.php';
include '../db.php';
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Cafeterias</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="bubble" style="width:120px;height:120px;left:10%;"></div>
<div class="bubble" style="width:90px;height:90px;left:30%;"></div>
<div class="bubble" style="width:140px;height:140px;left:52%;"></div>
<div class="bubble" style="width:100px;height:100px;left:72%;"></div>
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
    <div class="center">
      <h1 id="title">Choose a Cafeteria</h1>
      <p class="lead" id="desc">Select from the available cafeterias below to view their menu.</p>
    </div>

    <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-top:20px;">
      
      <?php
      // اجلب الكافتيريات من الداتا بيز
      $result = $conn->query("SELECT * FROM cafeterias");

      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $id = $row['id'];
              $name = $row['name'];
              $image = $row['image']; // الصورة من الداتا بيز
             echo "
                <div class='card' style='cursor:pointer' onclick=\"location.href='menu.php?cafeteria_id=$id'\">
                  <img src='../$image' alt='' style='width:100%;height:140px;object-fit:cover;border-radius:10px;'>
                  <h3 style='margin:12px;text-align:center'>$name</h3>
                </div>
                ";


          }
      } else {
          echo "<p style='text-align:center;color:#999'>No cafeterias found.</p>";
      }
      ?>

    </div>
  </div>
</main>


<script src="js/main.js"></script>
<script>document.querySelector('.lang-toggle').addEventListener('click', function(){ window.CafeLang.toggle(); });</script>
</body>
</html>
