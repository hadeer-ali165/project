<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['order_id']) && isset($_POST['rating'])){
    foreach($_POST['order_id'] as $idx => $order_id){
        $rating = (int)$_POST['rating'][$idx];
        if($rating < 1 || $rating > 5) continue;

        $sql = "INSERT INTO order_ratings (order_id, user_id, rating)
                VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $order_id, $user_id, $rating);
        $stmt->execute();
    }
}

header("Location: rating.php?success=1");
exit;
