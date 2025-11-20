<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// جلب بيانات الطالب
$user_res = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id' AND role='student'");
$user = mysqli_fetch_assoc($user_res);
if (!$user) die("Only students can place orders.");

$pickup_time = $_POST['pickup_time'] ?? null;
$note = $_POST['note'] ?? '';
$cafeteria_id = $_POST['cafeteria_id'] ?? null;

// جلب كل المنتجات من الكارت مع cafeteria_id واحد لكل منتج
$sql_cart = "SELECT ci.product_id, ci.quantity, p.price,
             (SELECT cc.cafeteria_id FROM category_cafeterias cc WHERE cc.category_id = p.category_id LIMIT 1) AS cafeteria_id
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             WHERE ci.user_id=?";
$stmt_cart = $conn->prepare($sql_cart);
$stmt_cart->bind_param("i", $user_id);
$stmt_cart->execute();
$result_cart = $stmt_cart->get_result();

$cart_items = [];
$total_price = 0;

while ($row = $result_cart->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
    if (!$cafeteria_id) $cafeteria_id = $row['cafeteria_id'];
}

if (empty($cart_items)) {
    $_SESSION['order_error'] = "Your cart is empty.";
    header("Location: cart.php");
    exit;
}

// التحقق من الرصيد
if ($user['balance'] < $total_price) {
    $_SESSION['order_error'] = "Insufficient balance. Please top up your account.";
    header("Location: cart.php");
    exit;
}

// إضافة الأوردر
$sql_order = "INSERT INTO orders (user_id, cafeteria_id, total_price, pickup_time, notes, status) 
              VALUES (?, ?, ?, ?, ?, 'pending')";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param("iiids", $user_id, $cafeteria_id, $total_price, $pickup_time, $note);
$stmt_order->execute();
$order_id = $stmt_order->insert_id;

// إضافة المنتجات للأوردر
$stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
foreach ($cart_items as $item) {
    $stmt_item->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
    $stmt_item->execute();
}

// خصم الرصيد
$new_balance = $user['balance'] - $total_price;
$stmt_balance = $conn->prepare("UPDATE users SET balance=? WHERE id=?");
$stmt_balance->bind_param("di", $new_balance, $user_id);
$stmt_balance->execute();

// مسح الكارت
$stmt_clear = $conn->prepare("DELETE FROM cart_items WHERE user_id=?");
$stmt_clear->bind_param("i", $user_id);
$stmt_clear->execute();

$_SESSION['order_success'] = "Order placed successfully!";
header("Location: cart.php");
exit;
?>

