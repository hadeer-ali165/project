<?php
session_start();
include '../db.php';

// إجمالي المستخدمين
$result = $conn->query("SELECT COUNT(*) AS total FROM users");
$row = $result->fetch_assoc();
$total_users = $row['total'];

// الطلاب
$result_students = $conn->query("SELECT COUNT(*) AS total_students FROM users WHERE role = 'student'");
$row_students = $result_students->fetch_assoc();
$total_students = $row_students['total_students'];

// الموظفين
$result_employee = $conn->query("SELECT COUNT(*) AS total_employee FROM users WHERE role = 'employee'");
$row_employee = $result_employee->fetch_assoc();
$total_employee = $row_employee['total_employee'];

// المستخدمين بانتظار الموافقة
$result_approve = $conn->query("SELECT COUNT(*) AS total_approve FROM users WHERE approved = 0");
$row_approve = $result_approve->fetch_assoc();
$total_approve = $row_approve['total_approve'];

// المستخدمين المحظورين
$result_blocked = $conn->query("SELECT COUNT(*) AS total_blocked FROM users WHERE blocked = 1");
$row_blocked = $result_blocked->fetch_assoc();
$total_blocked = $row_blocked['total_blocked'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cafe Management - User Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="./css/style.css"> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
:root { --primary-color: #28a745; }
.custom-new-user { background-color: var(--primary-color)!important; border-color: var(--primary-color)!important; color: white!important; font-weight: 600; }
.custom-search-input { border-radius: 50px!important; padding-left: 20px; }
.custom-search-btn { border-radius: 0 50px 50px 0!important; border-left: none!important; }
.badge-student { background-color: #0d6efd; color: white; }
.badge-staff { background-color: #6f42c1; color: white; }
.badge-pending { background-color: #ffc107; color: #343a40; }
.badge-blocked { background-color: #dc3545; color: white; }
.btn-unblock { background-color: #0d6efd; color: white; }
</style>
</head>
<body>
<div class="d-flex" id="wrapper">

<!-- Sidebar -->
<div class="sidebar border-end bg-white p-3" id="sidebar-wrapper">
    <div class="sidebar-heading fs-4 fw-bold mb-4">
        <i class="fas fa-mug-hot me-2"></i> <span class="logo-text">Cafe Manager</span>
    </div>
    <div class="list-group list-group-flush">
        <a href="Home.php" class="list-group-item list-group-item-action bg-light"><i class="fas fa-chart-line me-2"></i>Admin Dashboard</a>
        <a href="ecommerce.php" class="list-group-item list-group-item-action bg-light"><i class="fas fa-coffee me-2"></i>Menu Management</a>
        <a href="blog.php" class="list-group-item list-group-item-action bg-light"><i class="fas fa-clipboard-list me-2"></i>Order Processing</a>
        <a href="index.php" class="list-group-item list-group-item-action bg-light"><i class="fas fa-users-cog me-2"></i>Login / Register</a>

        <div class="list-group-item list-group-item-action bg-light text-secondary mt-3">SYSTEM MANAGEMENT</div>

        <a class="list-group-item list-group-item-action bg-light custom-dropdown-toggle active custom-sidebar-active" 
           data-bs-toggle="collapse" href="#pagesCollapse" role="button" aria-expanded="true" aria-controls="pagesCollapse">
            <i class="fas fa-user-shield me-2"></i> <span>Users & Cafeterias</span>
            <i class="fas fa-angle-down float-end pages-arrow"></i> 
        </a>

        <div class="collapse show" id="pagesCollapse">
            <div class="list-group list-group-flush ms-3">
                <a href="./users.php" class="list-group-item list-group-item-action bg-light sub-item active custom-sidebar-active">Manage Staff & Users</a>
                <a href="./cafeteria.php" class="list-group-item list-group-item-action bg-light sub-item">Cafeteria Details</a>
                <a href="" class="list-group-item list-group-item-action bg-light sub-item">Menu Details</a>
                <a href="#" class="list-group-item list-group-item-action bg-light sub-item">User Balances</a>
            </div>
        </div>

        <div class="list-group-item list-group-item-action bg-light text-secondary mt-3">MAINTENANCE</div>
        <a href="404-error.html" class="list-group-item list-group-item-action bg-light"><i class="far fa-frown me-2"></i>404 Error</a>

        <div class="user-profile mt-5 pt-3 border-top text-center">
            <img src="./imgs/avatar-1.jpg" alt="User" class="rounded-circle mb-2" width="50" height="50">
            <p class="mb-0 fw-bold"><?php echo isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin User'; ?></p>
            <small class="text-muted">Cafeteria Access</small>
        </div>
    </div>
</div>

<!-- Page Content -->
<div id="page-content-wrapper" class="p-4 bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom mb-4">
<div class="container-fluid">
<button class="btn btn-primary d-md-none" id="menu-toggle"><i class="fas fa-bars"></i></button>
<button class="btn btn-primary d-none d-md-block" id="sidebar-toggle-full"><i class="fas fa-arrow-alt-circle-left sidebar-toggle-icon"></i></button>
<div class="ms-auto d-flex align-items-center">
    <div class="input-group me-3 d-none d-lg-flex" style="max-width:300px;">
        <input type="text" class="form-control custom-search-input" placeholder="Search users by name/ID..." aria-label="Search">
        <button class="btn btn-outline-secondary custom-search-btn" type="button"><i class="fas fa-search"></i></button>
    </div>
    <div class="dropdown custom-admin-dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="./imgs/avatar-1.jpg" alt="Admin" class="rounded-circle me-2" width="40" height="40">
            <span class="d-none d-md-inline fw-bold"><?php echo isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin'; ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
            <li><h6 class="dropdown-header">Admin Access</h6></li>
            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
            <li><a class="dropdown-item" href="./profile.php"><i class="fas fa-user-circle me-2"></i>Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="auth.html"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
    </div>
</div>
</div>
</nav>

<div class="container-fluid">
<div class="d-flex justify-content-between align-items-center mb-4">
<h1 class="fw-bold mb-0">User Management & Access Control</h1>
</div>

<div class="mb-4">
<nav aria-label="breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="Home.php" class="text-decoration-none text-muted">Dashboard</a></li>
<li class="breadcrumb-item active" aria-current="page">Users & Cafeterias</li>
</ol>
</nav>
</div>

<div class="card p-4 shadow-sm">
<ul class="nav nav-tabs mb-4" id="userFilterTabs" role="tablist">
<li class="nav-item" role="presentation">
    <button class="nav-link active" id="all-users-tab" data-bs-toggle="tab" data-bs-target="#all-users" type="button" role="tab" aria-controls="all-users" aria-selected="true">All Users (<?php echo $total_users; ?>)</button>
</li>
<li class="nav-item" role="presentation">
    <button class="nav-link" id="students-tab" data-bs-toggle="tab" data-bs-target="#students" type="button" role="tab" aria-controls="students" aria-selected="false">Students (<?php echo $total_students; ?>)</button>
</li>
<li class="nav-item" role="presentation">
    <button class="nav-link" id="staff-tab" data-bs-toggle="tab" data-bs-target="#staff" type="button" role="tab" aria-controls="staff" aria-selected="false">Staff (<?php echo $total_employee; ?>)</button>
</li>
<li class="nav-item" role="presentation">
    <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab" aria-controls="pending" aria-selected="false">Pending Approval (<?php echo $total_approve; ?>)</button>
</li>
<li class="nav-item" role="presentation">
    <button class="nav-link" id="blocked-tab" data-bs-toggle="tab" data-bs-target="#blocked" type="button" role="tab" aria-controls="blocked" aria-selected="false">Blocked (<?php echo $total_blocked; ?>)</button>
</li>
</ul>

<div class="tab-content" id="userFilterContent">

<!-- All Users -->
<div class="tab-pane fade show active" id="all-users" role="tabpanel" aria-labelledby="all-users-tab">
<div class="table-responsive">
<table class="table align-middle custom-products-table">
<thead>
<tr>
<th>User ID</th><th>User Name</th><th>Role</th><th>Approved</th><th>Status</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php
$sql = "SELECT * FROM users ORDER BY id ASC";
$result = $conn->query($sql);
if($result->num_rows > 0):
while($row = $result->fetch_assoc()):
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><p class="mb-0 fw-bold"><?php echo $row['name']; ?></p></td>
<td><span class="badge <?php echo ($row['role']=='student')?'badge-student':'badge-staff'; ?>"><?php echo ucfirst($row['role']); ?></span></td>
<td><?php echo ($row['approved']==0)?'<span class="badge badge-pending">Pending</span>':'<span class="badge bg-success">Active</span>'; ?></td>
<td><?php echo ($row['blocked']==1)?'<span class="badge badge-blocked">Blocked</span>':'<span class="badge bg-success">Active</span>'; ?></td>
<td>
<div class="dropdown">
<i class="fas fa-ellipsis-v text-muted" role="button" data-bs-toggle="dropdown"></i>
<ul class="dropdown-menu">
<li><a class="dropdown-item" href="delete_user.php?id=<?php echo $row['id'];?>" onclick="return confirm('Delete this user?')"><i class="fas fa-trash me-2"></i>Delete User</a></li>
<?php if($row['blocked']==0): ?>
<li><a class="dropdown-item text-danger" href="block_user.php?id=<?php echo $row['id'];?>"><i class="fas fa-lock me-2"></i>Block User</a></li>
<?php else: ?>
<li><a class="dropdown-item text-primary" href="unblock_user.php?id=<?php echo $row['id'];?>"><i class="fas fa-unlock me-2"></i>Unblock User</a></li>
<?php endif;?>
</ul>
</div>
</td>
</tr>
<?php endwhile; endif; ?>
</tbody>
</table>
</div>
</div>

<!-- Students Tab -->
<div class="tab-pane fade" id="students" role="tabpanel" aria-labelledby="students-tab">
<div class="table-responsive">
<table class="table align-middle">
<thead><tr><th>ID</th><th>Name</th><th>Approved</th><th>Status</th></tr></thead>
<tbody>
<?php
$sql = "SELECT * FROM users WHERE role='student' ORDER BY id ASC";
$result = $conn->query($sql);
if($result->num_rows>0):
while($row=$result->fetch_assoc()):
?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo $row['name'];?></td>
<td><?php echo ($row['approved']==0)?'<span class="badge badge-pending">Pending</span>':'<span class="badge bg-success">Active</span>'; ?></td>
<td><?php echo ($row['blocked']==1)?'<span class="badge badge-blocked">Blocked</span>':'<span class="badge bg-success">Active</span>'; ?></td>
</tr>
<?php endwhile; endif; ?>
</tbody>
</table>
</div>
</div>

<!-- Staff Tab -->
<div class="tab-pane fade" id="staff" role="tabpanel" aria-labelledby="staff-tab">
<div class="table-responsive">
<table class="table align-middle">
<thead><tr><th>ID</th><th>Name</th><th>Approved</th><th>Status</th></tr></thead>
<tbody>
<?php
$sql = "SELECT * FROM users WHERE role='employee' ORDER BY id ASC";
$result = $conn->query($sql);
if($result->num_rows>0):
while($row=$result->fetch_assoc()):
?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo $row['name'];?></td>
<td><?php echo ($row['approved']==0)?'<span class="badge badge-pending">Pending</span>':'<span class="badge bg-success">Active</span>'; ?></td>
<td><?php echo ($row['blocked']==1)?'<span class="badge badge-blocked">Blocked</span>':'<span class="badge bg-success">Active</span>'; ?></td>
</tr>
<?php endwhile; endif; ?>
</tbody>
</table>
</div>
</div>

<!-- Pending Tab -->
<div class="tab-pane fade" id="pending" role="tabpanel" aria-labelledby="pending-tab">
<div class="table-responsive">
<table class="table align-middle">
<thead><tr><th>ID</th><th>Name</th><th>Role</th><th>Action</th></tr></thead>
<tbody>
<?php
$sql = "SELECT * FROM users WHERE approved=0 ORDER BY id ASC";
$result = $conn->query($sql);
if($result->num_rows>0):
while($row=$result->fetch_assoc()):
?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo $row['name'];?></td>
<td><?php echo ucfirst($row['role']);?></td>
<td>
<a href="approve_user.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Approve</a>
<a href="reject_user.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-danger"><i class="fas fa-times"></i> Reject</a>
</td>
</tr>
<?php endwhile; endif;?>
</tbody>
</table>
</div>
</div>

<!-- Blocked Tab -->
<div class="tab-pane fade" id="blocked" role="tabpanel" aria-labelledby="blocked-tab">
<div class="table-responsive">
<table class="table align-middle">
<thead><tr><th>ID</th><th>Name</th><th>Role</th><th>Action</th></tr></thead>
<tbody>
<?php
$sql = "SELECT * FROM users WHERE blocked=1 ORDER BY id ASC";
$result = $conn->query($sql);
if($result->num_rows>0):
while($row=$result->fetch_assoc()):
?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo $row['name'];?></td>
<td><?php echo ucfirst($row['role']);?></td>
<td><a href="unblock_user.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-primary"><i class="fas fa-unlock"></i> Unblock</a></td>
</tr>
<?php endwhile; endif;?>
</tbody>
</table>
</div>
</div>

</div>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/script.js"></script>
</body>
</html>
