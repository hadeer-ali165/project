<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_id = (int)$_POST['cart_id'];
    $action = $_POST['action'];
    $user_id = $_SESSION['user_id'];

    if ($action === 'increase' || $action === 'decrease') {
        // جلب الكمية الحالية
        $stmt = $conn->prepare("SELECT quantity FROM cart_items WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $cart_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $quantity = $row['quantity'];

            if ($action === 'increase') {
                $quantity++;
            } elseif ($action === 'decrease') {
                $quantity = max(1, $quantity - 1); // الحد الأدنى 1
            }

            // تحديث الكمية
            $stmt = $conn->prepare("UPDATE cart_items SET quantity=? WHERE id=? AND user_id=?");
            $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
            $stmt->execute();
        }
    } elseif ($action === 'remove') {
        // حذف المنتج من الكارت
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $cart_id, $user_id);
        $stmt->execute();

        // إضافة رسالة نجاح للحذف
        $_SESSION['order_success'] = "Item removed from cart!";
    }
}

header("Location: cart.php");
exit;
