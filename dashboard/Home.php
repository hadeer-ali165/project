<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}
?>
<?php
include "../db.php";

// =============================
// Total Orders
// =============================
$sql_total_orders = "SELECT COUNT(*) AS total_orders FROM orders";
$result_orders = $conn->query($sql_total_orders);

if(!$result_orders){
    die("SQL Error (total orders): " . $conn->error);
}
$total_orders = $result_orders->fetch_assoc()['total_orders'];


// =============================
// Pending Approvals (approved = 0)
// =============================
$sql_pending = "SELECT COUNT(*) AS pending_users FROM users WHERE approved = 0";
$result_pending = $conn->query($sql_pending);

if(!$result_pending){
    die("SQL Error (pending approvals): " . $conn->error);
}
$pending_approvals = $result_pending->fetch_assoc()['pending_users'];


// =============================
// Active Cafeterias
// NOTE: لازم جدولك اسمه cafeteria أو cafeterias؟
// لو جدولك اسمه cafeterias غيري السطر ده:
// FROM cafeteria → FROM cafeterias
// =============================
// ==== Active Cafeterias ====
$sql_cafes = "SELECT COUNT(*) AS active_cafes FROM cafeterias WHERE status = 1";
$result_cafes = $conn->query($sql_cafes);

if(!$result_cafes){
    die("SQL Error (active cafeterias): " . $conn->error);
}
$active_cafeterias = $result_cafes->fetch_assoc()['active_cafes'];



// =============================
// Blocked Users (blocked = 1)
// =============================
$sql_blocked = "SELECT COUNT(*) AS blocked_users FROM users WHERE blocked = 1";
$result_blocked = $conn->query($sql_blocked);

if(!$result_blocked){
    die("SQL Error (blocked users): " . $conn->error);
}
$blocked_users = $result_blocked->fetch_assoc()['blocked_users'];

$sql_last_pending = "SELECT * FROM users WHERE approved = 0 ORDER BY id DESC LIMIT 1";
$result_last_pending = $conn->query($sql_last_pending);

if($result_last_pending && $result_last_pending->num_rows > 0){
    $last_pending_user = $result_last_pending->fetch_assoc();
} else {
    $last_pending_user = null;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Management - Admin Dashboard</title>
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
                <a href="Home.php" class="list-group-item list-group-item-action bg-light active custom-sidebar-active">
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
                        <a href="./users.php" class="list-group-item list-group-item-action bg-light sub-item">Manage Staff & Users</a>
                        <a href="./cafeteria.php" class="list-group-item list-group-item-action bg-light sub-item">Cafeteria Details</a>
                        <a href="" class="list-group-item list-group-item-action bg-light sub-item">Menu Details </a>    
                        <a href="#" class="list-group-item list-group-item-action bg-light sub-item">User Balances</a>
                    </div>
                </div>

                <div class="list-group-item list-group-item-action bg-light text-secondary mt-3">MAINTENANCE</div>
                <a href="404-error.html" class="list-group-item list-group-item-action bg-light">
                    <i class="far fa-frown me-2"></i> <span>404 Error</span>
                </a>

                <div class="user-profile mt-5 pt-3 border-top text-center">
                    <img src="./imgs/avatar-1.jpg" alt="User" class="rounded-circle mb-2" width="50" height="50">
                    <p class="mb-0 fw-bold"><?php echo $_SESSION['admin_name']; ?></p>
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
                                <span class="d-none d-md-inline fw-bold"><?php echo $_SESSION['admin_name']; ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li><h6 class="dropdown-header">Admin Access</h6></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                                <li><a class="dropdown-item" href="./profile.php"><i class="fas fa-user-circle me-2"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="auth.html"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                        
                    </div>
                </div>
            </nav>
            
            <div class="container-fluid">
                
                <h1 class="fw-bold mb-4">Admin System Overview (FR13)</h1>
                
                <div class="mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Admin Dashboard</li>
                        </ol>
                    </nav>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card p-4 custom-metric-card-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <p class="mb-0 fw-bold text-muted">Total Orders</p>
                                <i class="fas fa-receipt fs-5 custom-icon-1"></i>
                            </div>
                            <h2 class="fw-bold mt-2"><?php echo $total_orders; ?></h2>
                            <small class="text-muted">Since Launch</small>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card p-4 custom-metric-card-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <p class="mb-0 fw-bold text-muted">Pending Approvals</p>
                                <i class="fas fa-user-clock fs-5 custom-icon-2"></i>
                            </div>
                            <h2 class="fw-bold mt-2 text-warning"><?php echo $pending_approvals; ?></h2>
                            <small class="text-muted">Staff and Students</small>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card p-4 custom-metric-card-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <p class="mb-0 fw-bold text-muted">Active Cafeterias</p>
                                <i class="fas fa-store-alt fs-5 custom-icon-3"></i>
                            </div>
                            <h2 class="fw-bold mt-2"><?php echo $active_cafeterias; ?></h2>
                            <small class="text-muted">Total University Cafes</small>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card p-4 custom-metric-card-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <p class="mb-0 fw-bold text-muted">Blocked Users</p>
                                <i class="fas fa-user-lock fs-5 custom-icon-4"></i>
                            </div>
                            <h2 class="fw-bold mt-2 text-danger"><?php echo $blocked_users; ?></h2>
                            <small class="text-muted">Due to repeated no-shows</small>
                        </div>
                    </div>
                </div>
                
<div class="card p-4 shadow-sm custom-card-list">
    <?php if($last_pending_user): ?>
    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
        <div class="d-flex align-items-center">
            <img src="placeholder-user.jpg" alt="User" class="rounded-circle me-3" width="40" height="40">
            <div>
                <p class="mb-0 fw-bold"><?php echo $last_pending_user['name'] . " (" . $last_pending_user['university_id'] . ")"; ?></p>
                <small class="text-muted">Role: <?php echo $last_pending_user['role']; ?></small>
            </div>
        </div>
        <div>
            <form method="post" class="d-inline">
                <input type="hidden" name="user_id" value="<?php echo $last_pending_user['id']; ?>">
                <button type="submit" name="approve_user" class="btn btn-sm btn-success me-2">Approve</button>
            </form>
            <form method="post" class="d-inline">
                <input type="hidden" name="user_id" value="<?php echo $last_pending_user['id']; ?>">
                <button type="submit" name="reject_user" class="btn btn-sm btn-danger">Reject</button>
            </form>
        </div>
    </div>
    <?php else: ?>
        <p class="text-muted">No pending users.</p>
    <?php endif; ?>

<a href="users.php" class="btn btn-outline-secondary w-100 mt-2">Manage All Users</a>
</div>


                    <div class="col-lg-6">
                        <h3 class="fw-bold mb-3">Cafeteria Management (FR13)</h3>
                        <div class="card p-4 shadow-sm">
                            <p class="text-muted">Quick access to essential management tools:</p>
                            <a href="./cafeteria.php" class="btn btn-outline-primary w-100 mb-2">Manage Cafeteria Details</a>
                            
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