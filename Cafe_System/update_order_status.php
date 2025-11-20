<?php
include '../includes/auth.php';
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    $allowed = ['pending', 'preparing', 'ready', 'delivered', 'not_received'];
    if (!in_array($status, $allowed)) {
        die('Invalid status');
    }

    if ($order_id > 0) {
        $status_safe = $conn->real_escape_string($status);
        $sql = "UPDATE orders SET status='$status_safe' WHERE id=$order_id";
        if ($conn->query($sql)) {
            echo "Order #$order_id status updated to $status";
        } else {
            echo "SQL Error: " . $conn->error;
        }
    } else {
        echo "Invalid order ID";
    }
}
?>
