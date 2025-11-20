<?php
session_start();
include '../db.php'; // عدلي المسار حسب مكان db.php

// عملية التسجيل عند الضغط على الفورم
if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['fullName']);
    $uni_id = mysqli_real_escape_string($conn, $_POST['uniId']);
    $email = mysqli_real_escape_string($conn, $_POST['emailReg']);
    $password = password_hash($_POST['passwordReg'], PASSWORD_DEFAULT);
    $role = $_POST['roleSel'];

    // تحقق إن الإيميل مش موجود قبل كده
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error = "Email already registered.";
    } else {
        $cafeteria_id = null;
        if($role === 'employee' && isset($_POST['cafeteria_id'])){
            $cafeteria_id = (int)$_POST['cafeteria_id'];
        }

        $sql = "INSERT INTO users (name, university_id, email, password, role, verified, approved, cafeteria_id)
                VALUES ('$name', '$uni_id', '$email', '$password', '$role', 1, 0, " . ($cafeteria_id ?? 'NULL') . ")";

        if(mysqli_query($conn, $sql)){
            $success = "Registered successfully! Your account is pending admin approval.";
        } else {
            $error = "Registration failed: " . mysqli_error($conn);
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Register</title>
<link rel="stylesheet" href="css/style.css">
<style>
/* Popup style */
.popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: linear-gradient(145deg, #f9f9f9, #e0e0e0);
    padding: 35px 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.35);
    border-radius: 15px;
    text-align: center;
    z-index: 1000;
    display: none;
    font-family: Arial, sans-serif;
}
.popup p { font-size: 16px; color: #333; margin-bottom: 20px; }
.popup button { padding: 12px 28px; border: none; background-color: #007bff; color: #fff; border-radius: 8px; font-size: 14px; cursor: pointer; transition: 0.3s; }
.popup button:hover { background-color: #0056b3; }
</style>
</head>
<body>

<header class="navbar" role="navigation">
  <div style="display:flex;align-items:center;gap:10px;">
    <div class="logo-circle"><img src="assets/8588a576-da54-4120-9437-2ff89d7489e5.jfif" alt="" style="width:40px;height:40px;border-radius:50%"></div>
    <div class="brand">Café</div>
  </div>
  <nav class="nav-links">
    <a href="index.php" data-link>Home</a>
    <a href="cafeteria.php" data-link>Cafeterias</a>
    <a href="cart.php" data-link>Cart</a>
    <a href="profile.php" data-link>Profile</a>
    <a href="rating.php" data-link>Rating</a>
    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'employee'): ?>
        <a href="notifications.php" data-link>Notifications</a>
    <?php endif; ?>
  </nav>
  <button class="lang-toggle">عربي</button>
</header>

<main class="page center">
  <div class="card" style="max-width:480px;margin:0 auto;">
    <p class="lead center">Register as Student or Cafeteria Staff. A verification code will be sent to your university email.</p>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" action="">
      <label>Full Name</label>
      <input name="fullName" type="text" placeholder="Eman Aly" required>
      <label>University ID</label>
      <input name="uniId" type="text" placeholder="20123456" required>
      <label>University Email</label>
      <input name="emailReg" type="email" placeholder="name@university.edu" required>
      <label>Password</label>
      <input name="passwordReg" type="password" placeholder="Strong password" required>

      <label>Role</label>
      <select name="roleSel" id="roleSel" style="width:100%;padding:10px;border-radius:10px;border:1px solid #ddd;">
        <option value="student">Student</option>
        <option value="employee">Cafeteria Employee</option>
      </select>

      <div id="cafeteriaDiv" style="margin-top:10px; display:none;">
        <label>Select Cafeteria</label>
        <select name="cafeteria_id" style="width:100%;padding:10px;border-radius:10px;border:1px solid #ddd;">
        <?php
        $cafeterias = mysqli_query($conn, "SELECT id, name FROM cafeterias");
        while($c = mysqli_fetch_assoc($cafeterias)){
            echo "<option value='{$c['id']}'>{$c['name']}</option>";
        }
        ?>
        </select>
      </div>

      <button class="btn" type="submit" name="register" style="width:100%;margin-top:12px;">Register</button>
    </form>
  </div>
</main>

<div class="popup" id="approvalPopup">
    <p>Your account is pending admin approval. Please wait until approval before accessing the cafeteria.</p>
    <button onclick="closePopup()">OK</button>
</div>

<script>
<?php if(isset($success)) { ?>
    document.getElementById('approvalPopup').style.display = 'block';
<?php } ?>

function closePopup(){
    document.getElementById('approvalPopup').style.display = 'none';
}

// Dropdown logic
document.addEventListener('DOMContentLoaded', function(){
    var roleSel = document.getElementById('roleSel');
    var cafeteriaDiv = document.getElementById('cafeteriaDiv');

    roleSel.addEventListener('change', function() {
        cafeteriaDiv.style.display = (this.value === 'employee') ? 'block' : 'none';
    });
});

document.querySelector('.lang-toggle').addEventListener('click', function(){
    window.CafeLang && window.CafeLang.toggle();
});
</script>

</body>
</html>


