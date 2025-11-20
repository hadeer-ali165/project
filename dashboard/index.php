<?php
session_start();
include '../db.php'; // ملف الاتصال بقاعدة البيانات

$error = '';

if(isset($_POST['login'])){
    $email = $_POST['emailInput'];
    $password = $_POST['passwordInput'];

    // التحقق من الادمن في جدول admins
    $stmt = $conn->prepare("SELECT * FROM admins WHERE email=? AND password=MD5(?)");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if($admin){
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        // التوجيه لداشبورد الادمن
        header("Location: Home.php");
        exit;
    } else {
        $error = "Invalid email or password."; // هنعرضه في toast
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Café</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="./css/style.css">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 p-md-5 custom-auth-card">

        <div class="text-center mb-4">
            <h1 class="fs-4 fw-bold text-success">
                <i class="fas fa-mug-hot me-2"></i> Cafe Admin
            </h1>
        </div>

        <form method="post">
            <div class="mb-3">
                <label for="emailInput" class="form-label">Email *</label>
                <input type="email" class="form-control" id="emailInput" name="emailInput" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label for="passwordInput" class="form-label">Password *</label>
                <input type="password" class="form-control" id="passwordInput" name="passwordInput" placeholder="Enter your password" required>
            </div>

            <button type="submit" name="login" class="btn btn-success w-100">Sign In</button>
        </form>

    </div>
</div>

<!-- Toast container -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1050">
  <div id="errorToast" class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <?php echo $error; ?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    <?php if($error): ?>
        var toastEl = document.getElementById('errorToast');
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    <?php endif; ?>
});
</script>

</body>
</html>
