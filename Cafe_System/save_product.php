<?php
include '../includes/auth.php';
include '../db.php';

session_start();

$user_id = $_SESSION['user_id'];
$user_res = mysqli_query($conn, "SELECT role, cafeteria_id FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_res);
$emp_cafeteria_id = $user['cafeteria_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? null;
    $name = $_POST['product_name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['product_price'];
    $status = $_POST['product_status'];
    $description = $_POST['product_description'];

    $image_name = '';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
        $image_name = time() . '_' . $_FILES['product_image']['name'];
        move_uploaded_file($_FILES['product_image']['tmp_name'], '../uploads/' . $image_name);
    }

    if ($product_id) {
        // Update product
        $sql = "UPDATE products SET 
                    product_name='$name',
                    category_id='$category_id',
                    price='$price',
                    status='$status',
                    description='$description'";
        if ($image_name) $sql .= ", image='$image_name'";
        $sql .= " WHERE id='$product_id'";
    } else {
        // Insert جديد
        $sql = "INSERT INTO products (product_name, category_id, price, status, description, image)
                VALUES ('$name', '$category_id', '$price', '$status', '$description', '$image_name')";
    }

    if ($conn->query($sql)) {
        // بعد الإضافة أو التعديل، رجع للـ cafeteria الخاصة باليوزر
        header("Location: menu.php?cafeteria_id=".$emp_cafeteria_id);
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

?>
