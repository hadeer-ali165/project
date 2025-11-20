<?php
// db.php - ملف الاتصال بقاعدة البيانات

$host = "localhost";       
$user = "root";            
$password = "";            
$dbname = "cafeteria_system"; 

// إنشاء الاتصال
$conn = mysqli_connect($host, $user, $password, $dbname);

// التحقق من الاتصال
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
