<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}
include '../db.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cafe Management - Cafeteria Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="./css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root { --primary-color: #28a745; }
.custom-new-product, .custom-save-btn {
    background-color: var(--primary-color) !important;
    border-color: var(--primary-color) !important;
    color: white !important;
    font-weight: 600;
}
.alert-fade { transition: opacity 0.5s ease; }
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
                <a href="Home.php" class="list-group-item list-group-item-action bg-light">
                    <i class="fas fa-chart-line me-2"></i> <span>Admin Dashboard</span>
                </a>
                <a href="ecommerce.php" class="list-group-item list-group-item-action bg-light">
                    <i class="fas fa-coffee me-2"></i> <span>Menu Management </span>
                </a>
                <a href="blog.php" class="list-group-item list-group-item-action bg-light">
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
                        <a href="./cafeteria.php" class="list-group-item list-group-item-action bg-light sub-item active custom-sidebar-active">Cafeteria Details </a>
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

    <!-- Page Content -->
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
                <h1 class="fw-bold mb-0">Cafeteria Management</h1>
                <button class="btn custom-new-product" data-bs-toggle="modal" data-bs-target="#addCafeteriaModal">
                    <i class="fas fa-plus me-2"></i> Add New Cafeteria
                </button>
            </div>

            <!-- success alert -->
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-fade" id="success-alert">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>

                <script>
                    setTimeout(() => {
                        let alertBox = document.getElementById("success-alert");
                        if(alertBox) alertBox.style.opacity = "0";
                    }, 5000);
                </script>
            <?php endif; ?>

            <div class="card p-4 shadow-sm">
                <div class="table-responsive">

                    <table class="table align-middle custom-products-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name & Image</th>
                                <th>Address</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php
                        $result = $conn->query("SELECT * FROM cafeterias ORDER BY id ASC");
                        while($row = $result->fetch_assoc()):
                        ?>

                        <tr>
                            <td><?= $row['id'] ?></td>

                            <td>
                                <div class="d-flex align-items-start">
                                    <img src="../<?= $row['image'] ?>" class="me-3" width="50" height="50" style="object-fit:cover;border-radius:6px;">
                                    <div>
                                        <p class="mb-0 fw-bold"><?= htmlspecialchars($row['name']) ?></p>
                                        <small class="text-muted"><?= htmlspecialchars($row['location']) ?></small>
                                    </div>
                                </div>
                            </td>

                            <td><?= htmlspecialchars($row['location']) ?></td>

                            <td>
                                <?= $row['status'] == 1
                                    ? '<span class="badge bg-success">Active</span>'
                                    : '<span class="badge bg-secondary">Inactive</span>'; ?>
                            </td>

                            <td>
                                <div class="dropdown">
                                    <i class="fas fa-ellipsis-v text-muted" data-bs-toggle="dropdown" style="cursor:pointer;"></i>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button class="dropdown-item editBtn"
                                                data-id="<?= $row['id'] ?>"
                                                data-name="<?= htmlspecialchars($row['name']) ?>"
                                                data-location="<?= htmlspecialchars($row['location']) ?>"
                                                data-status="<?= $row['status'] ?>"
                                                data-image="<?= $row['image'] ?>"
                                                data-bs-toggle="modal" data-bs-target="#editCafeteriaModal">
                                                <i class="fas fa-edit me-2"></i> Edit
                                            </button>
                                        </li>

                                        <li>
                                            <a class="dropdown-item text-danger"
                                               href="process_cafeteria.php?delete_id=<?= $row['id'] ?>"
                                               onclick="return confirm('Are you sure you want to delete this cafeteria?');">
                                                <i class="fas fa-trash-alt me-2"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <?php endwhile; ?>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>

    </div>
</div>

<!-- ADD Modal -->
<div class="modal fade" id="addCafeteriaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="process_cafeteria.php" method="POST" enctype="multipart/form-data">

                <div class="modal-header" style="border-bottom:1px solid var(--primary-color);">
                    <h5 class="modal-title fw-bold"><i class="fas fa-store me-2"></i> Add New Cafeteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cafeteria Name</label>
                        <input type="text" class="form-control" name="cafe_name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" class="form-control" name="cafe_location" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-select" name="cafe_status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Image</label>
                        <input type="file" class="form-control" name="cafe_image" accept="image/*">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn custom-save-btn">Save</button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- EDIT Modal -->
<div class="modal fade" id="editCafeteriaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="process_cafeteria.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="update_id" id="edit_id">

                <div class="modal-header" style="border-bottom:1px solid var(--primary-color);">
                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i> Edit Cafeteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cafeteria Name</label>
                        <input type="text" class="form-control" name="cafe_name" id="edit_name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" class="form-control" name="cafe_address" id="edit_location" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-select" name="cafe_status" id="edit_status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Image</label>
                        <input type="file" class="form-control" name="cafe_image" accept="image/*">
                        <img id="edit_preview" class="mt-2" width="80" height="80" style="object-fit:cover;border-radius:6px;">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn custom-save-btn" type="submit">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.querySelectorAll(".editBtn").forEach(btn => {
    btn.addEventListener("click", () => {
        document.getElementById("edit_id").value = btn.dataset.id;
        document.getElementById("edit_name").value = btn.dataset.name;
        document.getElementById("edit_location").value = btn.dataset.location;
        document.getElementById("edit_status").value = btn.dataset.status;

        document.getElementById("edit_preview").src = "../" + btn.dataset.image;
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/script.js"></script>
</body>
</html>
