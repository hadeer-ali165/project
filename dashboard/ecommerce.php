<?php
session_start();
include '../db.php'; // ربط قاعدة البيانات

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

// ===== إدارة الأقسام (Category) =====
if (isset($_POST['add_category'])) {

    $category_name = $conn->real_escape_string($_POST['category_name']);
    $cafeterias = $_POST['cafeteria_id'] ?? [];  // مصفوفة الكافتيريات

    // إضافة القسم أولاً
    $conn->query("INSERT INTO menu_categories (name, status) VALUES ('$category_name', 1)");
    $category_id = $conn->insert_id;

    // ربط القسم بالكافتيريات
    foreach($cafeterias as $caf_id){
        $caf_id = intval($caf_id); // تأمين الرقم
        $conn->query("INSERT INTO category_cafeterias (category_id, cafeteria_id) VALUES ($category_id, $caf_id)");
    }

    header("Location: ecommerce.php?cat_added=1");
    exit;
}

// GET handler لملئ مودال تعديل القسم (يرجع مصفوفة الـ cafeteria_id المرتبطة بالقسم)
if (isset($_GET['get_category_cafes'])) {
    $cat_id = intval($_GET['get_category_cafes']);

    // استخدم prepared statement حتى نتجنّب SQL injection
    $stmt = $conn->prepare("SELECT cafeteria_id FROM category_cafeterias WHERE category_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $cat_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $cafes = []; // نضمن ان المتغيّر موجود دائماً
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $cafes[] = intval($row['cafeteria_id']);
            }
        }

        // إرجاع JSON
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($cafes);
        exit();
    } else {
        // لو فشل الprepare، نرجع مصفوفة فاضية بدل تحذيرات
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([]);
        exit();
    }
}




// تغيير حالة القسم (تفعيل/إلغاء التفعيل)
if (isset($_GET['toggle_category'])) {
    $cat_id = intval($_GET['toggle_category']);

    $get = $conn->query("SELECT status FROM menu_categories WHERE id = $cat_id");
    $row = $get->fetch_assoc();
    $new_status = ($row['status'] == 1) ? 0 : 1;

    $conn->query("UPDATE menu_categories SET status = $new_status WHERE id = $cat_id");
    header("Location: ecommerce.php?cat_status_updated=1");
    exit();
}

// حذف القسم مع العلاقات
if (isset($_GET['delete_cat'])) {
    $cat_id = intval($_GET['delete_cat']);

    // حذف العلاقات أولاً
    $conn->query("DELETE FROM category_cafeterias WHERE category_id = $cat_id");
    // ثم حذف القسم
    $conn->query("DELETE FROM menu_categories WHERE id = $cat_id");

    header("Location: ecommerce.php?cat_deleted=1");
    exit();
}

if (isset($_POST['edit_category'])) {

    $cat_id = intval($_POST['category_id']);
    $name = $conn->real_escape_string($_POST['category_name']);
    $cafeterias = $_POST['cafeteria_id']; // array

    // حدّث الاسم
    $conn->query("UPDATE menu_categories SET name = '$name' WHERE id = $cat_id");

    // امسح العلاقات القديمة
    $conn->query("DELETE FROM menu_category_cafeterias WHERE category_id = $cat_id");

    // أضف الجديدة
    foreach ($cafeterias as $caf_id) {
        $caf_id = intval($caf_id);
        $conn->query("INSERT INTO menu_category_cafeterias (category_id, cafeteria_id)
                      VALUES ($cat_id, $caf_id)");
    }

    header("Location: ecommerce.php?category_updated=1");
    exit();
}


// ===== إدارة المنتجات (Product) =====
if(isset($_POST['add_product'])){
    $name = $conn->real_escape_string($_POST['product_name']);
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['product_price']);
    $status = intval($_POST['product_status']);
    $description = $conn->real_escape_string($_POST['product_description'] ?? '');
    $cafeterias = $_POST['cafeterias'] ?? []; // مصفوفة الكافتيريات
    $image_name = 'default.jpg';

    // رفع الصورة
    if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0){
        $ext = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
        $image_name = time().'.'.$ext;
        move_uploaded_file($_FILES['product_image']['tmp_name'], '../uploads/'.$image_name);
    }

    // إضافة المنتج
    $conn->query("INSERT INTO products (product_name, category_id, price, status, image, description) 
                  VALUES ('$name', $category_id, $price, $status, '$image_name', '$description')");
    $product_id = $conn->insert_id;

    // ربط المنتج بالكافتيريات
    foreach($cafeterias as $caf_id){
        $conn->query("INSERT INTO product_cafeterias (product_id, cafeteria_id) VALUES ($product_id, $caf_id)");
    }

    if($conn->error){
        die("Error inserting product: " . $conn->error);
    }

    header("Location: ecommerce.php?product_added=1");
    exit;
}

// ===== جلب الأقسام مع الكافتيريات =====
$categories = $conn->query("
    SELECT mc.*, GROUP_CONCAT(cc.cafeteria_id) AS cafeteria_ids
    FROM menu_categories mc
    LEFT JOIN category_cafeterias cc ON mc.id = cc.category_id
    GROUP BY mc.id
");

// ===== جلب المنتجات مع الكافتيريات =====
$products = $conn->query("
    SELECT p.*, GROUP_CONCAT(pc.cafeteria_id) AS cafeteria_ids, c.name AS category_name
    FROM products p
    JOIN menu_categories c ON p.category_id = c.id
    LEFT JOIN product_cafeterias pc ON p.id = pc.product_id
    GROUP BY p.id
");

// ===== جلب الكافتيريات للـ dropdown =====
$cafeterias_list = $conn->query("SELECT id, name FROM cafeterias ORDER BY name ASC");



//update products
if (isset($_GET['status'])) {
    $id = intval($_GET['status']);

    // جيب الحالة الحالية
    $res = $conn->query("SELECT status FROM products WHERE id = $id");
    $row = $res->fetch_assoc();
    $current = $row['status'];

    // اقلب الحالة
    $newStatus = ($current == 1) ? 0 : 1;

    $conn->query("UPDATE products SET status = $newStatus WHERE id = $id");

    $_SESSION['msg'] = "Product status updated.";

    header("Location: ecommerce.php");
    exit;
}

//delete product
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $conn->query("DELETE FROM products WHERE id = $id");

    // اختياري: رسالة نجاح
    $_SESSION['msg'] = "Product deleted successfully.";

    header("Location: ecommerce.php");
    exit;
}


// تعديل المنتج
// =======================
if (isset($_POST['edit_product'])) {

    $product_id      = intval($_POST['product_id']);
    $name            = $conn->real_escape_string($_POST['product_name']);
    $description     = $conn->real_escape_string($_POST['product_description']);
    $category_id     = intval($_POST['category_id']);
    $price           = floatval($_POST['product_price']);
    $status          = intval($_POST['product_status']);

    // -------------------------------------------
    // 1) لو في صورة جديدة
    // -------------------------------------------
    $new_image = "";

    if (!empty($_FILES['product_image']['name'])) {

        $image_name = time() . '_' . basename($_FILES['product_image']['name']);
        $target = "../uploads/" . $image_name;

        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target)) {

            // جيب الصورة القديمة عشان نحذفها
            $oldImgQuery = $conn->query("SELECT image FROM products WHERE id = $product_id");
            $old = $oldImgQuery->fetch_assoc();

            if (!empty($old['image']) && file_exists("../uploads/" . $old['image'])) {
                unlink("../uploads/" . $old['image']);
            }

            $new_image = ", image = '$image_name'";
        }
    }

    // -------------------------------------------
    // 2) التعديل
    // -------------------------------------------
    $sql = "
        UPDATE products 
        SET 
            product_name = '$name',
            description  = '$description',
            category_id  = $category_id,
            price        = $price,
            status       = $status
            $new_image
        WHERE id = $product_id
    ";

    if ($conn->query($sql)) {
        header("Location: ecommerce.php?product_updated=1");
        exit();
    } else {
        die("Error updating product: " . $conn->error);
    }
}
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
            --secondary-color: #007bff; /* Use blue for edits */
        }
        .custom-new-btn {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: white !important;
            font-weight: 600;
        }
        .custom-edit-btn {
            background-color: var(--secondary-color) !important;
            border-color: var(--secondary-color) !important;
            color: white !important;
            font-weight: 600;
        }
        /* تنسيقات الـ Dropdown في الجدول */
        .custom-products-table .dropdown-menu {
            z-index: 1000; 
        }
        .custom-products-table td {
            overflow: visible; 
        }
        .product-img {
            object-fit: cover;
            border-radius: 4px;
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
                <a href="ecommerce.php" class="list-group-item list-group-item-action bg-light active custom-sidebar-active">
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
                                <button class="btn custom-new-btn" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                    <i class="fas fa-plus me-2"></i> Add New Product
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle custom-products-table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Description</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody> 
                                        <?php if($products->num_rows > 0): ?>
                                            <?php while($row = $products->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-start">
                                                        <img src="../uploads/<?php echo $row['image']; ?>" class="product-img me-3" alt="Product Image" width="50" height="50">
                                                        <div>
                                                            <p class="mb-0 fw-bold"><?php echo $row['product_name']; ?></p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                <?php $short_desc = mb_substr($row['description'], 0, 50); ?>     
                                                <small class="text-muted d-block"><?php echo $short_desc . (strlen($row['description']) > 50 ? '...' : '');?></small></td>
                                                <td><?php echo $row['category_name']; ?></td>
                                                <td class="fw-semibold text-primary"><?php echo $row['price']; ?>$</td>
                                                <td>
                                                    <?php if($row['status'] > 0 && $row['status'] == 1): ?>
                                                        <span class="badge bg-success">Available</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Unavailable</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <i class="fas fa-ellipsis-v text-muted" role="button" data-bs-toggle="dropdown"></i>
                                                        <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item editProductBtn"
                                                             href="#"
                                                             data-bs-toggle="modal"
                                                             data-bs-target="#editProductModal"

                                                             data-id="<?= $row['id'] ?>"
                                                             data-name="<?= htmlspecialchars($row['product_name']) ?>"
                                                             data-desc="<?= htmlspecialchars($row['description']) ?>"
                                                             data-price="<?= $row['price'] ?>"
                                                             data-status="<?= $row['status'] ?>"
                                                             data-category="<?= $row['category_id'] ?>"
                                                             data-image="<?= $row['image'] ?>"
                                                            >
                                                             <i class="fas fa-edit me-2"></i> Edit Product
                                                            </a>
                                                        </li>
                                                            <li><a class="dropdown-item" href="ecommerce.php?status=<?= $row['id'] ?>"><i class="fas fa-toggle-on me-2"></i> Change Status</a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item text-danger" href="ecommerce.php?delete=<?= $row['id'] ?>"><i class="fas fa-trash-alt me-2"></i> Delete</a></li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr><td colspan='6' class='text-center text-muted py-4'>No products found. Add a new product to the menu.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">
                            <div class="d-flex justify-content-end mb-3">
                                <button class="btn custom-new-btn" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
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
                                        <?php
                                        if($categories->num_rows > 0) {
                                            $categories->data_seek(0); 
                                            while($cat = $categories->fetch_assoc()):
                                                $total_products_query = $conn->query("SELECT COUNT(*) AS total FROM products WHERE category_id=".$cat['id']);
                                                $total = $total_products_query ? $total_products_query->fetch_assoc()['total'] : 0;
                                        ?>
                                        <tr>
                                            <td><?php echo $cat['id']; ?></td>
                                            <td><p class="fw-bold mb-0"><?php echo $cat['name']; ?></p></td>
                                            <td><?php echo $total; ?></td>
                                               <td>
                                                     <?php if($cat['status'] > 0 && $cat['status'] == 1): ?>
                                                         <span class="badge bg-success">Active</span>
                                                     <?php else: ?>
                                                         <span class="badge bg-danger">Inactive</span>
                                                     <?php endif; ?>
                                                </td>          
                                                <td>
                                                <div class="dropdown">
                                                    <i class="fas fa-ellipsis-v text-muted" role="button" data-bs-toggle="dropdown"></i>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item edit-category"
                                                            href="#"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editCategoryModal"
                                                            data-id="<?= $cat['id'] ?>"
                                                            data-name="<?= htmlspecialchars($cat['name']) ?>"
                                                            >
                                                             <i class="fas fa-edit me-2"></i> Edit Category
                                                            </a>
                                                        </li>                                                        <li><a class="dropdown-item" href="ecommerce.php?toggle_category=<?= $cat['id'] ?>"><i class="fas fa-toggle-off me-2"></i> Deactivate</a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="ecommerce.php?delete_cat=<?= $cat['id'] ?>"><i class="fas fa-trash-alt me-2"></i> Delete Category</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                            endwhile;
                                        } else {
                                            echo "<tr><td colspan='5' class='text-center'>No categories found.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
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
                    <form method="POST" action="ecommerce.php">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="categoryName" class="form-label fw-semibold">Category Name</label>
                                <input type="text" class="form-control" id="categoryName" name="category_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Select Cafeterias</label>
                                <select class="form-select" name="cafeteria_id[]" multiple required>
                                    <?php
                                   $cafes = $conn->query("SELECT id, name FROM cafeterias ORDER BY name ASC");
                                        while($c = $cafes->fetch_assoc()){
                                          echo "<option value='".$c['id']."'>".$c['name']."</option>";
                                        }
                                    ?>
                                </select>
                                <small class="text-muted">Hold Ctrl (or Cmd on Mac) to select multiple cafeterias</small>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="add_category" class="btn custom-new-btn">Save Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="editCategoryModalLabel">
                            <i class="fas fa-edit me-2" style="color: var(--secondary-color);"></i> Edit Category
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="ecommerce.php"> 
                        <div class="modal-body">
                            <input type="hidden" name="category_id" id="editCategoryId">
                            
                            <div class="mb-3">
                                <label for="editCategoryName" class="form-label fw-semibold">Category Name</label>
                                <input type="text" class="form-control" id="editCategoryName" name="category_name" required placeholder="Current Category Name">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Select Cafeterias</label>
                                <select class="form-select" name="cafeteria_id[]" multiple required id="editCategoryCafeterias">
                                    <?php
                                   /* You'll need a way to re-fetch/re-use the cafeteria list for the edit modal */
                                   $cafes_edit = $conn->query("SELECT id, name FROM cafeterias ORDER BY name ASC");
                                        while($c = $cafes_edit->fetch_assoc()){
                                          echo "<option value='".$c['id']."'>".$c['name']."</option>";
                                        }
                                    ?>
                                </select>
                                <small class="text-muted">Hold Ctrl (or Cmd on Mac) to select multiple cafeterias</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="edit_category" class="btn custom-edit-btn">Save Changes</button>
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
                    <form method="POST" action="ecommerce.php" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="productName" class="form-label fw-semibold">Product Name</label>
                                <input type="text" class="form-control" id="productName" name="product_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="productDescription" class="form-label fw-semibold">Short Description</label>
                                <input type="text" class="form-control" id="productDescription" name="product_description" placeholder="Optional brief description">
                            </div>
                            <div class="mb-3">
                                <label for="productCategory" class="form-label fw-semibold">Category</label>
                                <select class="form-select" id="productCategory" name="category_id" required>
                                    <?php
                                    if($categories->num_rows > 0) {
                                        $categories->data_seek(0); 
                                        while($c = $categories->fetch_assoc()){
                                            echo "<option value='".$c['id']."'>".$c['name']."</option>";
                                        }
                                    } else {
                                        echo "<option value=''>No categories found</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="productPrice" class="form-label fw-semibold">Price ($)</label>
                                    <input type="number" step="0.01" class="form-control" id="productPrice" name="product_price" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="productInventory" class="form-label fw-semibold">Inventory Status</label>
                                    <select class="form-select" id="productInventory" name="product_status" required>
                                        <option value="1">Available</option>
                                        <option value="0">Unavailable</option>
                                    </select>
                                </div>

                            </div>
                            <div class="mb-3">
                                <label for="productImage" class="form-label fw-semibold">Product Image</label>
                                <input class="form-control" type="file" id="productImage" name="product_image" accept="image/*">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="add_product" class="btn custom-new-btn">Save Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="editProductModalLabel">
                            <i class="fas fa-edit me-2" style="color: var(--secondary-color);"></i> Edit Product
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="ecommerce.php" enctype="multipart/form-data">
                        <div class="modal-body">
                            <input type="hidden" name="product_id" id="editProductId">

                            <div class="mb-3">
                                <label for="editProductName" class="form-label fw-semibold">Product Name</label>
                                <input type="text" class="form-control" id="editProductName" name="product_name" required placeholder="Current Product Name">
                            </div>
                            <div class="mb-3">
                                <label for="editProductDescription" class="form-label fw-semibold">Short Description</label>
                                <input type="text" class="form-control" id="editProductDescription" name="product_description" placeholder="Current brief description">
                            </div>
                            <div class="mb-3">
                                <label for="editProductCategory" class="form-label fw-semibold">Category</label>
                                <select class="form-select" id="editProductCategory" name="category_id" required>
                                    <?php
                                    /* You'll need a way to re-fetch/re-use the category list for the edit modal */
                                    $categories->data_seek(0); 
                                    while($c = $categories->fetch_assoc()){
                                        echo "<option value='".$c['id']."'>".$c['name']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="editProductPrice" class="form-label fw-semibold">Price ($)</label>
                                    <input type="number" step="0.01" class="form-control" id="editProductPrice" name="product_price" required placeholder="Current Price">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="editProductInventory" class="form-label fw-semibold">Inventory Status</label>
                                    <select class="form-select" id="editProductInventory" name="product_status" required>
                                        <option value="1">Available</option>
                                        <option value="0">Unavailable</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="editProductImage" class="form-label fw-semibold">Product Image (Leave blank to keep current)</label>
                                <input class="form-control" type="file" id="editProductImage" name="product_image" accept="image/*">
                            </div>
                            <div id="currentProductImageDisplay"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="edit_product" class="btn custom-edit-btn">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./js/script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Function to handle Edit Product modal data population
            var editProductModal = document.getElementById('editProductModal');
            editProductModal.addEventListener('show.bs.modal', function (event) {
                // Button that triggered the modal
                var button = event.relatedTarget;
                // You'll need to fetch the product data (name, category, price, etc.) 
                // either by passing data attributes or using the product ID to make an AJAX call.
                
                // For demonstration, let's assume the data attributes are available on the 'Edit Product' link
                var productId = button.getAttribute('data-product-id');
                
                // In a real application, you would use this ID to fetch the current product data
                // from your server and populate the form fields (e.g., via AJAX).
                // Example of how to set the hidden ID field:
                var modalInputId = editProductModal.querySelector('#editProductId');
                modalInputId.value = productId;

                // *** Add your AJAX code here to load the data for the given productId ***
                // For now, the other fields have placeholder text.
            });

            // Function to handle Edit Category modal data population
            var editCategoryModal = document.getElementById('editCategoryModal');
            editCategoryModal.addEventListener('show.bs.modal', function (event) {
                // Button that triggered the modal
                var button = event.relatedTarget;
                var categoryId = button.getAttribute('data-category-id');

                // Example of how to set the hidden ID field:
                var modalInputId = editCategoryModal.querySelector('#editCategoryId');
                modalInputId.value = categoryId;

                // *** Add your AJAX code here to load the data for the given categoryId ***
                // For now, the other fields have placeholder text.
            });
        });
document.querySelectorAll('.editProductBtn').forEach(btn => {
    btn.addEventListener('click', function () {

        document.getElementById('editProductId').value = this.dataset.id;
        document.getElementById('editProductName').value = this.dataset.name;
        document.getElementById('editProductDescription').value = this.dataset.desc;
        document.getElementById('editProductPrice').value = this.dataset.price;
        document.getElementById('editProductInventory').value = this.dataset.status;
        document.getElementById('editProductCategory').value = this.dataset.category;

        // عرض الصورة الحالية
        const imgDiv = document.getElementById('currentProductImageDisplay');
        imgDiv.innerHTML = `<img src="../uploads/${this.dataset.image}" class="img-fluid mt-2" style="max-height:120px;border-radius:8px;">`;

    });
});

document.addEventListener("DOMContentLoaded", function () {

    const catBtns = document.querySelectorAll(".edit-category");

    catBtns.forEach(btn => {
        btn.addEventListener("click", function () {

            let catId = this.dataset.id;
            let catName = this.dataset.name;

            // 1) املأي الاسم
            document.getElementById("editCategoryId").value = catId;
            document.getElementById("editCategoryName").value = catName;

            // 2) هجيب الكافتيريات المرتبطة بالقسم
            fetch("get_category_cafeterias.php?category_id=" + catId)
                .then(res => res.json())
                .then(data => {
                    let selectBox = document.getElementById("editCategoryCafeterias");

                    // فضّي الاختيار
                    for (let opt of selectBox.options) {
                        opt.selected = false;
                    }

                    // علم اللي مرتبط
                    data.forEach(id => {
                        let opt = selectBox.querySelector(`option[value='${id}']`);
                        if (opt) opt.selected = true;
                    });
                });
        });
    });

});

</script>
</body>
</html>

