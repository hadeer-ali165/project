<?php
include '../includes/auth.php';
include '../db.php';

$user_id = $_SESSION['user_id'];
$user_res = mysqli_query($conn, "SELECT role, cafeteria_id FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_res);

$user_role = $user['role'] ?? ''; 
$is_student = ($user_role === 'student');
$is_employee = ($user_role === 'employee');

$emp_cafeteria_id = $user['cafeteria_id'] ?? null;

$cafeteria_id = isset($_GET['cafeteria_id']) ? (int)$_GET['cafeteria_id'] : 0;

// ====================
// جلب الأقسام المرتبطة بالكافتيريا
// ====================
$category_ids = [];
$categories_by_id = [];

$sql_categories = "
    SELECT mc.*
    FROM menu_categories mc
    INNER JOIN category_cafeterias cc 
        ON mc.id = cc.category_id
    WHERE cc.cafeteria_id = $cafeteria_id
";
$result_categories = $conn->query($sql_categories);

if ($result_categories && $result_categories->num_rows > 0) {
    while ($cat = $result_categories->fetch_assoc()) {
        $category_ids[] = $cat['id'];
        $categories_by_id[$cat['id']] = $cat['name'];
    }
}

// ====================
// جلب المنتجات
// ====================
$products = [];

if (!empty($category_ids)) {
    $ids_string = implode(',', $category_ids);
    $sql_products = "SELECT * FROM products WHERE category_id IN ($ids_string)";
    $result_products = $conn->query($sql_products);

    if ($result_products && $result_products->num_rows > 0) {
        while ($prod = $result_products->fetch_assoc()) {
            $products[] = $prod;
        }
    }
}

// ====================
// جلب الأقسام المسموح للموظف
// ====================
$allowed_categories = [];

if ($is_employee) {
    $sql_emp_categories = "
        SELECT category_id 
        FROM category_cafeterias 
        WHERE cafeteria_id = $emp_cafeteria_id
    ";
    $res_emp_cat = $conn->query($sql_emp_categories);

    if ($res_emp_cat && $res_emp_cat->num_rows > 0) {
        while ($row = $res_emp_cat->fetch_assoc()) {
            $allowed_categories[] = $row['category_id'];
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Menu</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/menu.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.action-btn {
    padding: 6px 14px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.2s;
    display: inline-block;
}
.edit-btn {
    background-color: #ffc107;
    color: #000;
}
.edit-btn:hover {
    background-color: #e0a800;
}
.delete-btn {
    background-color: #dc3545;
    color: #fff;
}
.delete-btn:hover {
    background-color: #b02a37;
}
</style>
</head>
<body>

<header class="navbar">
  <div style="display:flex;align-items:center;gap:10px;">
    <div class="logo-circle">
        <img src="assets/8588a576-da54-4120-9437-2ff89d7489e5.jfif" 
             style="width:40px;height:40px;border-radius:50%">
    </div>
    <div class="brand">Café</div>
  </div>

  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="cafeteria.php">Cafeterias</a>
    <a href="cart.php">Cart</a>
    <a href="profile.php">Profile</a>
    <a href="rating.php">Rating</a>

    <?php if ($is_employee): ?>
        <a href="notifications.php">Notifications</a>
    <?php endif; ?>
  </nav>

  <button class="lang-toggle">عربي</button>
</header>

<main class="menu-section">
  <div class="menu-header">
    <h1>Our Special Menu</h1>
    <p>Choose from our freshly prepared meals 🍽️</p>
  </div>

  <!-- Filter -->
  <div class="filter-buttons">
    <button class="filter-btn active" data-filter="all">All</button>

    <?php foreach ($categories_by_id as $id => $name): 
        $slug = strtolower($name);
    ?>
      <button class="filter-btn" data-filter="<?= $slug ?>">
        <?= ucfirst($slug) ?>
      </button>
    <?php endforeach; ?>
  </div>


  
<?php if ($is_employee): ?>
  <div class="mb-3 text-end">
      <button class="btn btn-success" onclick="openAddModal()">+ Add Product</button>
  </div>
<?php endif; ?>


  <!-- Products -->
  <div class="menu-grid">

<?php foreach ($products as $prod): 
    $cat_name = strtolower($categories_by_id[$prod['category_id']]);
?>
    <div class="menu-card" data-category="<?= $cat_name ?>">
        <img src="../uploads/<?= $prod['image'] ?>">

        <div class="menu-info">
            <h3><?= $prod['product_name'] ?></h3>
            <p><?= $prod['description'] ?></p>

            <div class="menu-footer">
                <span class="price">$<?= number_format($prod['price'],2) ?></span>

                <!-- Student -->
                <?php if ($is_student): ?>
                    <a href="add_to_cart.php?product_id=<?= $prod['id'] ?>&cafeteria_id=<?= $cafeteria_id ?>"
                       class="add-btn">Add to cart</a>

                <!-- Employee -->
                <?php elseif ($is_employee && in_array($prod['category_id'], $allowed_categories)): ?>
<button class="action-btn edit-btn btn btn-sm mt-1" 
                        onclick="openEditModal(<?= $prod['id'] ?>, '<?= htmlspecialchars($prod['product_name'], ENT_QUOTES) ?>', <?= $prod['category_id'] ?>, <?= $prod['price'] ?>, <?= $prod['status'] ?>, '<?= htmlspecialchars($prod['description'], ENT_QUOTES) ?>')">Edit</button>
                    <a href="#" 
   class="action-btn delete-btn" 
   data-product-id="<?= $prod['id'] ?>"
   onclick="openDeleteModal(this)">Delete</a>

                <?php endif; ?>

            </div>
        </div>
    </div>
<?php endforeach; ?>

  </div>
</main>

<!-- Modal (Add/Edit Product) -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" action="save_product.php" enctype="multipart/form-data">
        <div class="modal-header">
            <h5 class="modal-title" id="productModalLabel">Add / Edit Product</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="product_id" id="modalProductId">
            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" class="form-control" name="product_name" id="modalProductName" required>
            </div>
            <div class="mb-3">
                <label>Category</label>
                <select class="form-select" name="category_id" id="modalProductCategory" required>
                    <?php foreach ($categories_by_id as $id => $name): ?>
                        <option value="<?= $id ?>"><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Price</label>
                <input type="number" step="0.01" class="form-control" name="product_price" id="modalProductPrice" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select class="form-select" name="product_status" id="modalProductStatus" required>
                    <option value="1">Available</option>
                    <option value="0">Unavailable</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea class="form-control" name="product_description" id="modalProductDescription"></textarea>
            </div>
            <div class="mb-3">
                <label>Image</label>
                <input type="file" class="form-control" name="product_image" id="modalProductImage">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this product?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var productModalEl = document.getElementById('productModal');
var productModal = new bootstrap.Modal(productModalEl);
// Language toggle
document.querySelector('.lang-toggle').onclick = () => alert("Language toggled!");

// Filter
document.querySelectorAll('.filter-btn').forEach(btn =>
    btn.onclick = () => {
        document.querySelector('.filter-btn.active').classList.remove('active');
        btn.classList.add('active');

        let f = btn.dataset.filter;
        document.querySelectorAll('.menu-card').forEach(card => {
            card.style.display = (f === "all" || card.dataset.category === f) ? "block" : "none";
        });
    }
);
var confirmDeleteModalEl = document.getElementById('confirmDeleteModal');
var confirmDeleteModal = new bootstrap.Modal(confirmDeleteModalEl);

function openDeleteModal(el) {
    var productId = el.getAttribute('data-product-id');
    var cafeteriaId = <?= $emp_cafeteria_id ?>; // من PHP
    document.getElementById('confirmDeleteBtn').href = 'delete_product.php?product_id=' + productId + '&cafeteria_id=' + cafeteriaId;
    confirmDeleteModal.show();
}

// Modal functions
function openAddModal() {
    document.getElementById('productModalLabel').innerText = 'Add New Product';
    document.getElementById('modalProductId').value = '';
    document.getElementById('modalProductName').value = '';
    document.getElementById('modalProductCategory').value = '';
    document.getElementById('modalProductPrice').value = '';
    document.getElementById('modalProductStatus').value = '1';
    document.getElementById('modalProductDescription').value = '';
    document.getElementById('modalProductImage').value = '';

    productModal.show(); // <-- مهم جداً
}

function openEditModal(id, name, category_id, price, status, description) {
    document.getElementById('productModalLabel').innerText = 'Edit Product';
    document.getElementById('modalProductId').value = id;
    document.getElementById('modalProductName').value = name;
    document.getElementById('modalProductCategory').value = category_id;
    document.getElementById('modalProductPrice').value = price;
    document.getElementById('modalProductStatus').value = status;
    document.getElementById('modalProductDescription').value = description;
    document.getElementById('modalProductImage').value = '';

    productModal.show(); // <-- هنا أيضاً
}

</script>

</body>
</html>
