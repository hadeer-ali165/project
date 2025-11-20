<?php
session_start();
include '../db.php'; // عدلي المسار حسب مكان db.php

if(!isset($_SESSION['user_id'])){
   
    header("Location: ../cafe_System/index.php");
    exit;
}

// جلب بيانات المستخدم للتحقق من الموافقة
$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id' LIMIT 1");
$user = mysqli_fetch_assoc($result);

// إذا لم يوافق الأدمن على المستخدم، نعرض 404
if($user['approved'] != 1){
    http_response_code(404);
    include '../404.html'; // صفحة 404 موجودة عندك
    exit;
}
?>

