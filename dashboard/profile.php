<?php

session_start();
include '../db.php';
if(!isset($_SESSION['admin_id'])){
    header("Location: auth.php");
    exit;
}


$admin_id = $_SESSION['admin_id'] ?? 1; 

$success_msg = "";
$error_msg = "";

// تحديث الاسم و الإيميل
if(isset($_POST['update_details'])){
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE admins SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $fullName, $email, $admin_id);
    if($stmt->execute()){
        $success_msg = "Account details updated successfully!";
    } else {
        $error_msg = "Failed to update account details.";
    }
}

// تحديث الباسورد
if(isset($_POST['update_password'])){
    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmNewPassword = $_POST['confirmNewPassword'];

    $stmt = $conn->prepare("SELECT password FROM admins WHERE id=?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    // التحقق من الباسورد الحالي باستخدام MD5
    if(md5($currentPassword) !== $admin['password']){
        $error_msg = "Current password is incorrect.";
    } elseif($newPassword !== $confirmNewPassword){
        $error_msg = "New passwords do not match.";
    } else {
        $newHashed = md5($newPassword);
        $update = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
        $update->bind_param("si", $newHashed, $admin_id);
        if($update->execute()){
            $success_msg = "Password updated successfully!";
        } else {
            $error_msg = "Failed to update password.";
        }
    }
}

// جلب بيانات الادمن لعرضها
$stmt = $conn->prepare("SELECT * FROM admins WHERE id=?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Management - Admin Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <div class="d-flex" id="wrapper">
        
        <div class="sidebar border-end bg-white p-3" id="sidebar-wrapper">
            <div class="sidebar-heading fs-4 fw-bold mb-4">
                <i class="fas fa-mug-hot me-2"></i> <span class="logo-text">Cafe Manager</span>
            </div>
            <div class="list-group list-group-flush">
                <a href="Home.php" class="list-group-item list-group-item-action bg-light">
                    <i class="fas fa-chart-line me-2"></i> <span>Admin Dashboard</span>
                </a>
                <a href="ecommerce.php" class="list-group-item list-group-item-action bg-light">
                    <i class="fas fa-coffee me-2"></i> <span>Menu Management</span>
                </a>
                <a href="blog.php" class="list-group-item list-group-item-action bg-light">
                    <i class="fas fa-clipboard-list me-2"></i> <span>Order Processing</span>
                </a>
                <a href="index.php" class="list-group-item list-group-item-action bg-light">
                    <i class="fas fa-users-cog me-2"></i> <span>Login / Register</span>
                </a>
                
                <div class="list-group-item list-group-item-action bg-light text-secondary mt-3">SYSTEM MANAGEMENT</div>
                
                <a class="list-group-item list-group-item-action bg-light custom-dropdown-toggle" 
                   data-bs-toggle="collapse" 
                   href="#pagesCollapse" 
                   role="button" 
                   aria-expanded="false" 
                   aria-controls="pagesCollapse">
                    <i class="fas fa-user-shield me-2"></i> <span>Users & Cafeterias</span>
                    <i class="fas fa-angle-down float-end pages-arrow"></i> 
                </a>

                <div class="collapse" id="pagesCollapse">
                    <div class="list-group list-group-flush ms-3">
                        <a href="./users.php" class="list-group-item list-group-item-action bg-light sub-item">Manage Staff & Users (FR11)</a>
                        <a href="./cafeteria.php" class="list-group-item list-group-item-action bg-light sub-item">Cafeteria Details (FR13)</a>
                        <a href="" class="list-group-item list-group-item-action bg-light sub-item">Menu Details </a>
                        <a href="#" class="list-group-item list-group-item-action bg-light sub-item">User Balances (FR8)</a>
                    </div>
                </div>

                <div class="list-group-item list-group-item-action bg-light text-secondary mt-3">MAINTENANCE</div>
                <a href="404-error.html" class="list-group-item list-group-item-action bg-light">
                    <i class="far fa-frown me-2"></i> <span>404 Error</span>
                </a>

                <div class="user-profile mt-5 pt-3 border-top text-center">
                    <img src="./imgs/avatar-1.jpg" alt="User" class="rounded-circle mb-2" width="50" height="50">
                    <p class="mb-0 fw-bold"><?= $admin['name'] ?></p>
                    <small class="text-muted">Full System Access</small>
                </div>
            </div>
        </div>

        <div id="page-content-wrapper" class="p-4 bg-light">
            
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4">
                <div class="container-fluid">
                    
                    <button class="btn btn-primary d-md-none" id="menu-toggle"><i class="fas fa-bars"></i></button>
                    <button class="btn btn-primary d-none d-md-block" id="sidebar-toggle-full">
                        <i class="fas fa-arrow-alt-circle-left sidebar-toggle-icon"></i>
                    </button>
                    
                    <div class="ms-auto d-flex align-items-center">
                        <div class="input-group me-3 d-none d-lg-flex custom-search-bar">
                            <input type="text" class="form-control" placeholder="Search the system..." aria-label="Search">
                            <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
                        </div>
                        
                        <div class="dropdown custom-admin-dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="./imgs/avatar-1.jpg" alt="Admin" class="rounded-circle me-2" width="40" height="40">
                                <span class="d-none d-md-inline fw-bold"><?= $admin['name'] ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li><h6 class="dropdown-header">Admin Access</h6></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                                <li><a class="dropdown-item active" href="admin-profile.php"><i class="fas fa-user-circle me-2"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="auth.html"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                        
                    </div>
                </div>
            </nav>
            
            <div class="container-fluid">
                
                <h1 class="fw-bold mb-4">Admin Profile & Security</h1>
                
                <?php if($success_msg) echo '<div class="alert alert-success">'.$success_msg.'</div>'; ?>
                <?php if($error_msg) echo '<div class="alert alert-danger">'.$error_msg.'</div>'; ?>

                <div class="mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Profile</li>
                        </ol>
                    </nav>
                </div>

                <div class="card p-4 shadow-sm">
                    <ul class="nav nav-tabs custom-profile-tabs mb-4" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="true">
                                <i class="fas fa-user-edit me-2"></i> Account Details
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">
                                <i class="fas fa-lock me-2"></i> Change Password
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="profileTabsContent">
                        
                        <div class="tab-pane fade show active" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <h4 class="fw-bold mb-3">Update Personal Information</h4>
                            <form method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="fullName" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" name="fullName" id="fullName" value="<?= $admin['name'] ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" name="email" id="email" value="<?= $admin['email'] ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="role" class="form-label">Role</label>
                                        <input type="text" class="form-control" id="role" value="Super Admin" readonly>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" name="update_details" class="btn btn-success custom-save-btn">
                                            <i class="fas fa-save me-2"></i> Save Changes
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        
                        <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                            <h4 class="fw-bold mb-3">Security & Password Update</h4>
                            <form method="POST" style="max-width: 450px;">
                                <div class="mb-3">
                                    <label for="currentPassword" class="form-label">Current Password</label>
                                    <input type="password" class="form-control" name="currentPassword" id="currentPassword" required>
                                </div>
                                <div class="mb-3">
                                    <label for="newPassword" class="form-label">New Password</label>
                                    <input type="password" class="form-control" name="newPassword" id="newPassword" required>
                                </div>
                                <div class="mb-4">
                                    <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" name="confirmNewPassword" id="confirmNewPassword" required>
                                </div>
                                
                                <button type="submit" name="update_password" class="btn btn-danger custom-save-btn-danger">
                                    <i class="fas fa-key me-2"></i> Update Password
                                </button>
                            </form>
                        </div>
                        
                    </div>
                </div>

            </div>
        </div>
    </div>
<script>

  const alerts = document.querySelectorAll('.alert');

  alerts.forEach(alert => {
   
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
   
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./js/script.js"></script>
</body>
</html>
