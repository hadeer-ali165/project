<?php
include '../db.php';
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $sql = "UPDATE users SET approved = 1 WHERE id = $id";
    $conn->query($sql);
}
header("Location: users.php");
exit;
?>
