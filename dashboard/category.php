<?php 
// يمكنك تضمين ملفات الـ PHP الضرورية هنا
// require_once 'config.php';
// session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Management - Menu Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --primary-color: #28a745; 
        }
        .custom-new-btn {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: white !important;
            font-weight: 600;
        }
        
        /* تنسيقات الـ Dropdown في الجدول (مكررة للتأكيد) */
        .custom-products-table .dropdown-menu {
            z-index: 1000; 
        }
        .custom-products-table td {
            overflow: visible; 
        }
    </style>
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
                <a href="menu_management.php" class="list-group-item list-group-item-action bg-light active custom-sidebar-active">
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
                        <a href="manage_users.php" class="list-group-item list-group-item-action bg-light sub-item">Manage Staff & Users </a>
                        <a href="./cafeteria.php" class="list-group-item list-group-item-action bg-light sub-item">Cafeteria Details </a>
                        <a href="#" class="list-group-item list-group-item-action bg-light sub-item">User Balances</a>
                    </div>
                </div>

                <div class="list-group-item list-group-item-action bg-light text-secondary mt-3">MAINTENANCE</div>
                <a href="404-error.html" class="list-group-item list-group-item-action bg-light">
                    <i class="far fa-frown me-2"></i> <span>404 Error</span>
                </a>

                <div class="user-profile mt-5 pt-3 border-top text-center">
                    <img src="./imgs/avatar-1.jpg" alt="User" class="rounded-circle mb-2" width="50" height="50">
                    <p class="mb-0 fw-bold"><?php echo isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin User'; ?></p>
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
                            <input type="text" class="form-control" placeholder="Search the menu..." aria-label="Search">
                            <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
                        </div>
                        
                        <div class="dropdown custom-admin-dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="./imgs/avatar-1.jpg" alt="Admin" class="rounded-circle me-2" width="40" height="40">
                                <span class="d-none d-md-inline fw-bold"><?php echo isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin'; ?></span>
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
                    <h1 class="fw-bold mb-0">Menu & Product Management</h1>
                </div>
                
                <div class="mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="Home.php" class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Menu Management</li>
                        </ol>
                    </nav>
                </div>

                <div class="card p-4 shadow-sm">
                    
                    <ul class="nav nav-tabs mb-4" id="menuTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab" aria-controls="products" aria-selected="true">
                                <i class="fas fa-boxes me-2"></i> Products (المنتجات)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab" aria-controls="categories" aria-selected="false">
                                <i class="fas fa-tags me-2"></i> Categories (الأقسام)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="menuContent">
                        
                        <div class="tab-pane fade show active" id="products" role="tabpanel" aria-labelledby="products-tab">
                            
                            <div class="d-flex justify-content-end mb-3">
                                <button class="btn custom-new-btn" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#addProductModal">
                                    <i class="fas fa-plus me-2"></i> Add New Product
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table align-middle custom-products-table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Inventory</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody> 
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-start">
                                                    <img src="./imgs/coffee_cup.jpg" class="product-img me-3" alt="Product Image" width="50" height="50">
                                                    <div>
                                                        <p class="mb-0 fw-bold">Signature Latte</p>
                                                        <small class="text-muted d-block">Espresso & Milk</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Hot Drinks</td>
                                            <td class="fw-semibold text-primary">5.50$</td>
                                            <td>235</td>
                                            <td><span class="badge bg-success">Available</span></td>
                                            <td>
                                                <div class="dropdown">
                                                    <i class="fas fa-ellipsis-v text-muted" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i> Edit Product</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="fas fa-toggle-on me-2"></i> Change Status</a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash-alt me-2"></i> Delete</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-start">
                                                    <img src="./imgs/sandwich.jpg" class="product-img me-3" alt="Product Image" width="50" height="50">
                                                    <div>
                                                        <p class="mb-0 fw-bold">Chicken Sandwich</p>
                                                        <small class="text-muted d-block">Freshly Prepared</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Sandwiches</td>
                                            <td class="fw-semibold text-primary">4.00$</td>
                                            <td>55</td>
                                            <td><span class="badge bg-warning text-dark">Low Stock</span></td>
                                            <td>
                                                <div class="dropdown">
                                                    <i class="fas fa-ellipsis-v text-muted" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i> Edit Product</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="fas fa-toggle-on me-2"></i> Change Status</a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash-alt me-2"></i> Delete</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                        
                        <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">
                            
                            <div class="d-flex justify-content-end mb-3">
                                <button class="btn custom-new-btn" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#addCategoryModal">
                                    <i class="fas fa-plus me-2"></i> Add New Category
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Category ID</th>
                                            <th>Category Name</th>
                                            <th>Total Products</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>CAT-001</td>
                                            <td><p class="fw-bold mb-0">Hot Drinks</p></td>
                                            <td>12</td>
                                            <td><span class="badge bg-success">Active</span></td>
                                            <td>
                                                <div class="dropdown">
                                                    <i class="fas fa-ellipsis-v text-muted" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i> Edit Name</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="fas fa-toggle-off me-2"></i> Deactivate</a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash-alt me-2"></i> Delete Category</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>CAT-002</td>
                                            <td><p class="fw-bold mb-0">Sandwiches</p></td>
                                            <td>5</td>
                                            <td><span class="badge bg-success">Active</span></td>
                                            <td>
                                                <div class="dropdown">
                                                    <i class="fas fa-ellipsis-v text-muted" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i> Edit Name</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="fas fa-toggle-off me-2"></i> Deactivate</a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash-alt me-2"></i> Delete Category</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="addCategoryModalLabel">
                        <i class="fas fa-tags me-2" style="color: var(--primary-color);"></i> Add New Category
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="categoryName" class="form-label fw-semibold">Category Name (Arabic/English)</label>
                            <input type="text" class="form-control" id="categoryName" placeholder="E.g., Desserts or مشروبات ساخنة" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn custom-new-btn">
                            <i class="fas fa-save me-2"></i> Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="addProductModalLabel">
                        <i class="fas fa-plus me-2" style="color: var(--primary-color);"></i> Add New Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form>
                    <div class="modal-body">
                        
                        <div class="mb-3">
                            <label for="productName" class="form-label fw-semibold">Product Name</label>
                            <input type="text" class="form-control" id="productName" placeholder="E.g., Cappuccino" required>
                        </div>

                        <div class="mb-3">
                            <label for="productCategory" class="form-label fw-semibold">Category</label>
                            <select class="form-select" id="productCategory" required>
                                <option selected>Hot Drinks</option>
                                <option>Sandwiches</option>
                                <option>Desserts</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="productPrice" class="form-label fw-semibold">Price ($)</label>
                                <input type="number" step="0.01" class="form-control" id="productPrice" placeholder="5.50" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="productInventory" class="form-label fw-semibold">Inventory/Stock</label>
                                <input type="number" class="form-control" id="productInventory" value="0" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="productImage" class="form-label fw-semibold">Product Image</label>
                            <input class="form-control" type="file" id="productImage" accept="image/*">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn custom-new-btn">
                            <i class="fas fa-save me-2"></i> Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./js/script.js"></script>
</body>
</html>