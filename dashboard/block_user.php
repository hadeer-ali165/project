<?php
include "../db.php";

$id = $_GET['id'];
$sql = "UPDATE users SET blocked = 1 WHERE id = $id";

if ($conn->query($sql)) {
    header("Location: users.php");
    exit();
}
?>
