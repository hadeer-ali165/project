<?php
session_start();
include '../db.php';

// ضمان وجود مجلد uploads
$uploadDir = '../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

/* --------------------------------------------------------
   ADD NEW CAFETERIA
---------------------------------------------------------*/
if (isset($_POST['cafe_name']) && !isset($_POST['update_id'])) {

    $name = $_POST['cafe_name'];
    $address = $_POST['cafe_location'];
    $status = $_POST['cafe_status'];

    // الصورة الافتراضية
    $image = 'uploads/placeholder-cafe.jpg';

    // رفع الصورة
    if (isset($_FILES['cafe_image']) && $_FILES['cafe_image']['error'] === 0) {

        $ext = strtolower(pathinfo($_FILES['cafe_image']['name'], PATHINFO_EXTENSION));
        $newName = 'cafe_' . time() . '.' . $ext;
        $imagePath = $uploadDir . $newName;

        if (move_uploaded_file($_FILES['cafe_image']['tmp_name'], $imagePath)) {
            $image = 'uploads/' . $newName;
        }
    }

    // إدخال البيانات
    $sql = "INSERT INTO cafeterias (name, location, `status`, image) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL ERROR: " . $conn->error);
    }

    $stmt->bind_param("ssis", $name, $address, $status, $image);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "Cafeteria added successfully!";
    header('Location: cafeteria.php');
    exit();
}

/* --------------------------------------------------------
   UPDATE CAFETERIA
---------------------------------------------------------*/
if (isset($_POST['update_id'])) {

    $id = intval($_POST['update_id']);
    $name = $_POST['cafe_name'];
    $address = $_POST['cafe_address'];
    $status = $_POST['cafe_status'];

    // الحصول على الصورة القديمة
    $res = $conn->query("SELECT image FROM cafeterias WHERE id = $id");
    $oldImage = $res->fetch_assoc()['image'];

    $newImage = $oldImage; // الافتراضي

    // لو المستخدم رفع صورة جديدة
    if (isset($_FILES['cafe_image']) && $_FILES['cafe_image']['error'] === 0) {

        $ext = strtolower(pathinfo($_FILES['cafe_image']['name'], PATHINFO_EXTENSION));
        $newName = 'cafe_' . time() . '.' . $ext;
        $imagePath = $uploadDir . $newName;

        if (move_uploaded_file($_FILES['cafe_image']['tmp_name'], $imagePath)) {
            $newImage = 'uploads/' . $newName;

            // حذف الصورة القديمة لو ليست default
            if ($oldImage != 'uploads/placeholder-cafe.jpg' && file_exists('../' . $oldImage)) {
                unlink('../' . $oldImage);
            }
        }
    }

    // تحديث البيانات
    $sql = "UPDATE cafeterias SET name=?, location=?, status=?, image=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $name, $address, $status, $newImage, $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "Cafeteria updated successfully!";
    header('Location: cafeteria.php');
    exit();
}

/* --------------------------------------------------------
   DELETE CAFETERIA
---------------------------------------------------------*/
if (isset($_GET['delete_id'])) {

    $id = intval($_GET['delete_id']);

    // حذف الصورة
    $res = $conn->query("SELECT image FROM cafeterias WHERE id = $id");
    if ($res && $row = $res->fetch_assoc()) {
        $imgPath = '../' . $row['image'];
        if (file_exists($imgPath) && !str_contains($row['image'], 'placeholder')) {
            unlink($imgPath);
        }
    }

    // حذف السجل
    $conn->query("DELETE FROM cafeterias WHERE id=$id");

    // إعادة ترقيم الـ IDs
    $conn->query("SET @count = 0");
    $conn->query("UPDATE cafeterias SET id = @count:=@count+1 ORDER BY id");

    // إعادة ضبط AUTO_INCREMENT
    $conn->query("ALTER TABLE cafeterias AUTO_INCREMENT = 1");

    $_SESSION['success'] = "Cafeteria deleted successfully!";
    header('Location: cafeteria.php');
    exit();
}
?>

