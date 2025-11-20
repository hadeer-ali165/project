<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// جلب بيانات المستخدم
$user_res = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_res);
if (!$user) die("User not found.");

// جلب عناصر الكارت مع بيانات المنتج + cafeteria_id واحد لكل منتج
$sql = "SELECT ci.id as cart_id, ci.quantity, p.id as product_id, p.product_name, p.price, p.image,
       (SELECT cc.cafeteria_id FROM category_cafeterias cc WHERE cc.category_id = p.category_id LIMIT 1) AS cafeteria_id
        FROM cart_items ci
        JOIN products p ON ci.product_id = p.id
        WHERE ci.user_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) die("Prepare failed: " . $conn->error);

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_price = 0;
$cafeteria_id = null;

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
    if (!$cafeteria_id) $cafeteria_id = $row['cafeteria_id'];
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Cart</title>
<link rel="stylesheet" href="css/style.css">
<style>
.success-msg { padding:12px 16px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:8px; margin-bottom:16px; text-align:center; }
.error-msg { padding:12px; background:#f8d7da; color:#721c24; border-radius:8px; margin-bottom:16px; text-align:center; }
</style>
</head>
<body>
<header class="navbar">
  <div style="display:flex;align-items:center;gap:10px;">
    <div class="logo-circle"><img src="assets/8588a576-da54-4120-9437-2ff89d7489e5.jfif" alt="" style="width:40px;height:40px;border-radius:50%"></div>
    <div class="brand">Café</div>
  </div>
  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="cafeteria.php">Cafeterias</a>
    <a href="cart.php">Cart</a>
    <a href="profile.php">Profile</a>
    <a href="rating.php">Rating</a>
    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'staff'): ?>
        <a href="notifications.php" data-link>Notifications</a>
    <?php endif; ?>
  </nav>
  <button class="lang-toggle">عربي</button>
</header>

<main class="page">
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <h2>My Cart</h2>
      <div class="small">Balance: <strong>$<?= number_format($user['balance'],2) ?></strong></div>
    </div>

    <?php if(isset($_SESSION['order_success'])): ?>
        <div class="success-msg"><?= $_SESSION['order_success']; ?></div>
        <?php unset($_SESSION['order_success']); ?>
    <?php endif; ?>

    <?php if(isset($_SESSION['order_error'])): ?>
        <div class="error-msg"><?= $_SESSION['order_error']; ?></div>
        <?php unset($_SESSION['order_error']); ?>
    <?php endif; ?>

    <?php if (!empty($cart_items)) { ?>
    <table style="width:100%;margin-top:16px;border-collapse:collapse">
      <thead style="background:#f3f7f1">
        <tr>
            <th>Item</th>
            <th>Image</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($cart_items as $item) { ?>
        <tr style="text-align:center">
          <td><?= htmlspecialchars($item['product_name']) ?></td>
          <td><img style="width:50px;height:50px" src="../uploads/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['product_name']) ?>"></td>
          <td>
            <form method="post" action="update_cart.php" style="display:inline">
                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                <input type="hidden" name="action" value="decrease">
                <button type="submit">-</button>
            </form>
            <?= $item['quantity'] ?>
            <form method="post" action="update_cart.php" style="display:inline">
                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                <input type="hidden" name="action" value="increase">
                <button type="submit">+</button>
            </form>
          </td>
          <td>$<?= number_format($item['price'],2) ?></td>
          <td>$<?= number_format($item['price']*$item['quantity'],2) ?></td>
          <td>
            <form method="post" action="update_cart.php">
                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                <input type="hidden" name="action" value="remove">
                <button>Remove</button>
            </form>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>

    <div style="display:flex;justify-content:space-between;margin-top:18px;">
        <div class="small">You can modify quantities or remove items</div>
        <div style="display:flex;align-items:center;gap:12px">
            <div class="small">Total: <strong>$<?= number_format($total_price,2) ?></strong></div>
            <button class="btn" id="confirmBtn">Confirm Order</button>
        </div>
    </div>

    <div id="orderModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);justify-content:center;align-items:center;">
      <div style="background:#fff;padding:20px;border-radius:10px;max-width:400px;width:90%;">
        <h3>Confirm Your Order</h3>
        <form id="orderForm" method="post" action="confirm_order.php">
          <input type="hidden" name="cafeteria_id" value="<?= $cafeteria_id ?>">
          <div>
            <label for="pickup_time">Pickup Time:</label>
            <input type="datetime-local" name="pickup_time" id="pickup_time" required style="width:100%; padding:6px;">
          </div>
          <div>
            <label for="note">Note (optional):</label>
            <textarea name="note" id="note" style="width:100%; padding:6px;"></textarea>
          </div>
          <div style="display:flex;justify-content:space-between;gap:10px;">
            <button type="submit" class="btn">Confirm</button>
            <button type="button" class="btn muted" id="cancelModal">Cancel</button>
          </div>
        </form>
      </div>
    </div>

    <?php } else { ?>
      <p>Your cart is empty.</p>
    <?php } ?>
  </div>
</main>

<script>
document.querySelector('.lang-toggle').addEventListener('click', function(){});
const modal = document.getElementById('orderModal');
document.getElementById('confirmBtn').addEventListener('click', () => { modal.style.display='flex'; });
document.getElementById('cancelModal').addEventListener('click', ()=>{ modal.style.display='none'; });
</script>
</body>
</html>

