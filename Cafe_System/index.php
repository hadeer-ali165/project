<?php
session_start();
include '../db.php'; // عدلي المسار حسب مكان db.php

$errors = [];
$showPendingPopup = false;

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Server-side validation
    if(empty($email)) $errors['email'] = "Email is required.";
    if(empty($password)) $errors['password'] = "Password is required.";

    if(empty($errors)){
        $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
        if(mysqli_num_rows($result) > 0){
            $user = mysqli_fetch_assoc($result);
            if(password_verify($password, $user['password'])){
                
                if($user['verified'] != 1){
                    $errors['general'] = "Your account is not verified yet.";
                } elseif($user['approved'] != 1){
                    // حسابه مش موافق عليه
                    $showPendingPopup = true;
                } else {
                    // تسجيل الدخول ناجح
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];

                    // إذا كان الموظف يروح مباشرة للمنيو الخاص بالكافتيريا
                    if($user['role'] === 'employee') {
                        header("Location: menu.php?cafeteria_id=" . $user['cafeteria_id']);
                        exit;
                    }

                    // أي مستخدم آخر يروح للصفحة العامة
                    header("Location: cafeteria.php");
                    exit;
                }

            } else {
                $errors['password'] = "Incorrect password.";
            }
        } else {
            $errors['email'] = "Email not registered.";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Login</title>
<link rel="stylesheet" href="css/style.css">
<style>
/* Popup style */
.popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: linear-gradient(145deg, #f9f9f9, #e0e0e0);
    padding: 30px 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.35);
    border-radius: 15px;
    text-align: center;
    z-index: 1000;
    display: none;
}
.popup p {
    font-size: 16px;
    color: #333;
    margin-bottom: 20px;
}
.popup button {
    padding: 12px 28px;
    border: none;
    background-color: #007bff;
    color: #fff;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}
.popup button:hover {
    background-color: #0056b3;
}

/* Inline error messages */
.error {
    color: #ff0000;
    font-size: 13px;
    margin-top: 4px;
    height: 16px;
}
</style>
</head>
<body>

<!-- Navbar -->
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
    <a href="notifications.php" data-link>Notifications</a>
  </nav>
  <button class="lang-toggle" aria-label="Toggle language">عربي</button>
</header>

<main class="page center">
  <div class="card" style="max-width:420px;margin:0 auto;">
    <div class="login-logo">
      <img src="./assets/8588a576-da54-4120-9437-2ff89d7489e5.jfif" alt="Café Logo">
    </div>
    <h2 class="center">Welcome back</h2>
    <p class="lead center">Sign in to continue to Café</p>

    <?php if(isset($errors['general'])) echo "<p style='color:red;'>{$errors['general']}</p>"; ?>

    <form method="POST" action="">
      <input name="email" type="email" placeholder="Email" value="<?= isset($email)?htmlspecialchars($email):'' ?>">
      <div class="error"><?= $errors['email']??'' ?></div>

      <input name="password" type="password" placeholder="Password">
      <div class="error"><?= $errors['password']??'' ?></div>

      <button class="btn" type="submit" name="login" style="width:100%;margin-top:6px;">Login</button>
      <div style="margin-top:10px"><a href="register.php" data-link>Don't have an account? Register</a></div>
    </form>
  </div>
</main>

<!-- Popup -->
<div class="popup" id="pendingPopup">
    <p>Your account is pending admin approval. Please wait until approval before accessing the cafeteria.</p>
    <button onclick="closePopup()">OK</button>
</div>

<script>
// Language toggle
document.querySelector('.lang-toggle').addEventListener('click', function(){
    window.CafeLang && window.CafeLang.toggle();
});

// Show pending popup if account not approved
<?php if($showPendingPopup){ ?>
    document.getElementById('pendingPopup').style.display = 'block';
<?php } ?>

function closePopup(){
    document.getElementById('pendingPopup').style.display = 'none';
}
</script>
</body>
</html>


