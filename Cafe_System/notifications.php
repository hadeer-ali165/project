<?php
include '../includes/auth.php';
include '../db.php';

$user_id = $_SESSION['user_id'];

// ===========================
// جلب جميع الأوردرات
// ===========================
$orders = [];
$sql_orders = "
    SELECT o.id AS order_id, o.user_id, u.name AS user_name, o.total_price, o.order_time, o.pickup_time, o.status, o.notes
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
";
$res_orders = $conn->query($sql_orders);

if (!$res_orders) {
    die("SQL Error: " . $conn->error);
}

if ($res_orders->num_rows > 0) {
    while ($row = $res_orders->fetch_assoc()) {
        $order_id = $row['order_id'];
        $items = [];

        // جلب المنتجات المرتبطة بكل أوردر
        $res_items = $conn->query("
            SELECT p.product_name 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = $order_id
        ");
        if ($res_items && $res_items->num_rows > 0) {
            while ($item = $res_items->fetch_assoc()) {
                $items[] = $item['product_name'];
            }
        }

        $orders[] = [
            'id' => $order_id,
            'student' => $row['user_name'],
            'items' => $items,
            'total' => $row['total_price'],
            'order_time' => $row['order_time'],
            'pickup_time' => $row['pickup_time'],
            'status' => $row['status'],
            'notes' => $row['notes']
        ];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Notifications</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card {
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 8px;
    box-shadow: 0 0 6px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<header class="navbar">
  <div style="display:flex;align-items:center;gap:10px;">
    <div class="logo-circle">
      <img src="assets/8588a576-da54-4120-9437-2ff89d7489e5.jfif" alt="" style="width:40px;height:40px;border-radius:50%">
    </div>
    <div class="brand">Café</div>
  </div>
  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="cafeteria.php">Cafeterias</a>
    <a href="cart.php">Cart</a>
    <a href="profile.php">Profile</a>
    <a href="rating.php">Rating</a>
    <a href="notifications.php">Notifications</a>
  </nav>
  <button class="lang-toggle">عربي</button>
</header>

<main class="page container mt-4">
  <h2>Order Notifications</h2>
  <div id="ordersList"></div>
</main>

<script>
// البيانات من PHP
var orders = <?php echo json_encode($orders); ?>;

// الحالات المتاحة
var statuses = ['pending', 'preparing', 'ready', 'delivered', 'not_received'];

function renderOrders() {
    var container = document.getElementById('ordersList');
    container.innerHTML = '';

    orders.forEach(function(o) {
        var div = document.createElement('div');
        div.className = 'card';

        // انشاء select لتغيير الحالة
        var select = document.createElement('select');
        select.className = 'form-select form-select-sm mb-2';
        statuses.forEach(function(s) {
            var option = document.createElement('option');
            option.value = s;
            option.text = s.charAt(0).toUpperCase() + s.slice(1);
            if (s === o.status) option.selected = true;
            select.appendChild(option);
        });

        // زر الحفظ
        var saveBtn = document.createElement('button');
        saveBtn.className = 'btn btn-success btn-sm';
        saveBtn.textContent = 'Save Status';
        saveBtn.onclick = function() {
            var newStatus = select.value;
            // طلب AJAX لتحديث الحالة
            fetch('update_order_status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'order_id=' + o.id + '&status=' + newStatus
            })
            .then(res => res.text())
            .then(resText => {
                alert(resText);
                // تحديث الحالة محليًا في الـ DOM
                o.status = newStatus;
                renderOrders();
            })
            .catch(err => alert('Error: '+err));
        };

        div.innerHTML = `
            <h4>Order #${o.id}</h4>
            <p><strong>Student:</strong> ${o.student}</p>
            <p><strong>Items:</strong> ${o.items.join(', ')}</p>
            <p><strong>Total:</strong> $${parseFloat(o.total).toFixed(2)}</p>
            <p><strong>Order Time:</strong> ${o.order_time}</p>
            <p><strong>Pickup Time:</strong> ${o.pickup_time}</p>
            <p><strong>Notes:</strong> ${o.notes ? o.notes : '-'}</p>
            <p><strong>Current Status:</strong></p>
        `;
        div.appendChild(select);
        div.appendChild(saveBtn);

        container.appendChild(div);
    });
}

renderOrders();
</script>

</body>
</html>
