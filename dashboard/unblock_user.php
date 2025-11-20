<?php
include "../db.php";

$id = $_GET['id'];
$sql = "UPDATE users SET blocked = 0 WHERE id = $id";

if ($conn->query($sql)) {
    header("Location: users.php");
    exit();
}
?>
