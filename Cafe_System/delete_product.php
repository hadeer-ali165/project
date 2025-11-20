<?php
session_start();
include '../includes/auth.php';
include '../db.php';

$user_id = $_SESSION['user_id'];
$user_res = mysqli_query($conn, "SELECT cafeteria_id FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_res);
$emp_cafeteria_id = $user['cafeteria_id'] ?? 0;

// استقبل product_id و cafeteria_id من الرابط
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
$cafeteria_id = isset($_GET['cafeteria_id']) ? (int)$_GET['cafeteria_id'] : $emp_cafeteria_id;

if ($product_id) {
    $sql = "DELETE FROM products WHERE id = $product_id";
    if ($conn->query($sql)) {
        // بعد الحذف، رجع للـ cafeteria الخاصة بالموظف
        header("Location: menu.php?cafeteria_id=".$cafeteria_id);
        exit;
    } else {
        echo "Error deleting product: " . $conn->error;
    }
} else {
    header("Location: menu.php?cafeteria_id=".$cafeteria_id);
    exit;
}
