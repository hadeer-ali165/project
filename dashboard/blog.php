<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

$count_pending = 0;
$count_preparing = 0;
$count_ready = 0;
$count_delivered = 0;
$count_not_received = 0;

$orders = [];

// جلب الطلبات + المستخدم
$sql = "
    SELECT o.*, u.name AS user_name
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
";
$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {

    while ($row = mysqli_fetch_assoc($res)) {

        $row['id'] = (int)($row['id'] ?? 0);
        $row['status'] = $row['status'] ?? 'pending';
        $row['pickup_time'] = $row['pickup_time'] ?? null;
        $row['total_price'] = (float)($row['total_price'] ?? 0);
        $row['user_name'] = $row['user_name'] ?? 'Unknown';
        $row['notes'] = $row['notes'] ?? '';

        switch ($row['status']) {
            case 'pending': $count_pending++; break;
            case 'preparing': $count_preparing++; break;
            case 'ready': $count_ready++; break;
            case 'delivered': $count_delivered++; break;
            case 'not_received': $count_not_received++; break;
        }

        // جلب المنتجات داخل الطلب
        $items_sql = "
            SELECT oi.*, p.product_name
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = {$row['id']}
        ";

        $items_res = mysqli_query($conn, $items_sql);
        $items = [];

        if ($items_res && mysqli_num_rows($items_res) > 0) {
            while ($it = mysqli_fetch_assoc($items_res)) {
                $it['product_name'] = $it['product_name'] ?? 'Product';
                $it['quantity'] = (int)($it['quantity'] ?? 1);
                $items[] = $it;
            }
        }

        $row['items'] = $items;
        $orders[] = $row;
    }
}

$sql_new_count = "SELECT COUNT(*) AS total_new FROM orders WHERE status = 'pending'";
$res_new = mysqli_query($conn, $sql_new_count);
$row_new = mysqli_fetch_assoc($res_new);
$total_new_orders = $row_new['total_new'];

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Management - Order Processing</title>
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
                    <i class="fas fa-coffee me-2"></i> <span>Menu Management </span>
                </a>
                <a href="blog.php" class="list-group-item list-group-item-action bg-light active custom-sidebar-active">
                    <i class="fas fa-clipboard-list me-2"></i> <span>Order Processing </span>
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
                        <a href="./users.php" class="list-group-item list-group-item-action bg-light sub-item">Manage Staff & Users </a>
                        <a href="./cafeteria.php" class="list-group-item list-group-item-action bg-light sub-item">Cafeteria Details </a>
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
                    <small class="text-muted">Cafeteria Access</small>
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
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="fw-bold mb-0">Order Processing Queue </h1>
                    <span class="badge bg-danger custom-notification-badge p-2">
                        <i class="fas fa-bell me-1"></i> New Orders: <?php echo $total_new_orders; ?>
                    </span>
                </div>
                
                <div class="mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Orders</li>
                        </ol>
                    </nav>
                </div>

<div class="d-flex mb-4 custom-blog-tabs">
        <div class="me-4 custom-tab-item active" data-status="pending">
            Pending <span class="fw-bold ms-1"><?= $count_pending ?></span>
        </div>
        <div class="me-4 custom-tab-item" data-status="preparing">
            Preparing <span class="fw-bold ms-1"><?= $count_preparing ?></span>
        </div>
        <div class="me-4 custom-tab-item" data-status="ready">
            Ready <span class="fw-bold ms-1"><?= $count_ready ?></span>
        </div>
        <div class="me-4 custom-tab-item" data-status="delivered">
            Delivered <span class="fw-bold ms-1"><?= $count_delivered ?></span>
        </div>
        <div class="me-4 custom-tab-item" data-status="not_received">
            Not Received <span class="fw-bold ms-1"><?= $count_not_received ?></span>
        </div>
    </div>


                <div class="card p-4 shadow-sm">
                    <div class="table-responsive">
                        <table class="table align-middle custom-products-table">
                            <thead>
                                <tr>
                                    <th>Order ID / Items</th>
                                    <th>Pickup Time</th>
                                    <th>Total Bill</th>
                                    <th>Order Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
<tbody id="ordersTableBody">
<?php foreach ($orders as $order): ?>
<tr class="order-row" data-status="<?= $order['status'] ?>">

    <td>
        <p class="mb-0 fw-bold">#ORD-<?= $order['id'] ?></p>
        <small class="text-muted d-block">
            <?php foreach ($order['items'] as $item): ?>
                <?= $item['product_name'] ?> (x<?= $item['quantity'] ?>),
            <?php endforeach; ?>
        </small>
        <small class="text-muted">Customer: <?= htmlspecialchars($order['user_name']) ?></small>
    </td>

    <td><?= date("h:i A", strtotime($order['pickup_time'])) ?></td>

    <td><?= number_format($order['total_price'], 2) ?>$</td>

    <td>
        <?php
            $s = $order['status'];
            if ($s == 'pending') echo '<span class="badge bg-warning">Pending</span>';
            elseif ($s == 'preparing') echo '<span class="badge bg-primary">Preparing</span>';
            elseif ($s == 'ready') echo '<span class="badge bg-info">Ready</span>';
            elseif ($s == 'delivered') echo '<span class="badge bg-success">Delivered</span>';
            elseif ($s == 'not_received') echo '<span class="badge bg-danger">Not Received</span>';
        ?>
    </td>

    <td>
        <?php if ($order['status'] == 'pending'): ?>
            <a href="update_status.php?id=<?= $order['id'] ?>&status=preparing" class="btn btn-sm btn-success me-2">Confirm</a>
            <a href="update_status.php?id=<?= $order['id'] ?>&status=not_received" class="btn btn-sm btn-danger">Cancel</a>

        <?php elseif ($order['status'] == 'preparing'): ?>
            <a href="update_status.php?id=<?= $order['id'] ?>&status=ready" class="btn btn-sm btn-info text-white">Mark Ready</a>

        <?php elseif ($order['status'] == 'ready'): ?>
            <a href="update_status.php?id=<?= $order['id'] ?>&status=delivered" class="btn btn-sm btn-secondary">Mark Picked Up</a>

        <?php else: ?>
            <span class="text-muted small">No Action</span>
        <?php endif; ?>
    </td>

</tr>
<?php endforeach; ?>
</tbody>

                        </table>
                    </div>
                    </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./js/script.js"></script>
    <script>
const tabs = document.querySelectorAll('.custom-tab-item');
const rows = document.querySelectorAll('.order-row');

// عند الضغط على تاب
tabs.forEach(tab => {
    tab.addEventListener('click', () => {

        // تفعيل التاب
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        let status = tab.dataset.status;

        // فلترة الطلبات
        rows.forEach(r => {
            if (r.dataset.status === status) {
                r.style.display = "";
            } else {
                r.style.display = "none";
            }
        });
    });
});
</script>

</body>
</html>