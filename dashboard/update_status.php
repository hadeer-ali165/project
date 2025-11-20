<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    die("Missing parameters");
}

$order_id = intval($_GET['id']);
$new_status = $_GET['status'];

// تحديث حالة الطلب
$update_sql = "UPDATE orders SET status = ? WHERE id = ?";
$stmt = mysqli_prepare($conn, $update_sql);
mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
mysqli_stmt_execute($stmt);

// ===============
//  📌 نظام البلوك
// ===============

// 1) جيبي user_id للطلب ده
$user_sql = "SELECT user_id FROM orders WHERE id = ?";
$user_stmt = mysqli_prepare($conn, $user_sql);
mysqli_stmt_bind_param($user_stmt, "i", $order_id);
mysqli_stmt_execute($user_stmt);
$result = mysqli_stmt_get_result($user_stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $user_id = $row['user_id'];

    // 2) احسبي عدد الطلبات not_received للطالب ده
    $check_sql = "
        SELECT COUNT(*) AS count_bad 
        FROM orders 
        WHERE user_id = $user_id 
        AND status = 'not_received'
    ";
    $check_res = mysqli_query($conn, $check_sql);
    $bad_count = mysqli_fetch_assoc($check_res)['count_bad'];

    // 3) لو وصل لـ 3 → يتعمله بلوك
    if ($bad_count >= 3) {
        $block_sql = "UPDATE users SET blocked = 1 WHERE id = $user_id";
        mysqli_query($conn, $block_sql);
    }
}


header("Location: blog.php");
exit;
?>
