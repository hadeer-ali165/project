<?php
include '../includes/auth.php';
include '../db.php';

$user_id = $_SESSION['user_id'];

// جلب كل الأوردرات الخاصة باليوزر
$sql = "SELECT o.*, GROUP_CONCAT(CONCAT(oi.quantity, 'x ', p.product_name) SEPARATOR ', ') AS items
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$orders = $res->fetch_all(MYSQLI_ASSOC);
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Café - Rating</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<header class="navbar" role="navigation">
  <div style="display:flex;align-items:center;gap:10px;">
    <div class="logo-circle"><img src="assets/8588a576-da54-4120-9437-2ff89d7489e5.jfif" alt="" style="width:40px;height:40px;border-radius:50%"></div>
    <div class="brand">Café</div>
  </div>
  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="cafeteria.php">Cafeterias</a>
    <a href="cart.php">Cart</a>
    <a href="profile.php">Profile</a>
    <a href="rating.php">Rating</a>
   <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'staff'): ?>
        <a href="notifications.php" data-link>Notifications</a>
    <?php endif; ?>
  </nav>
  <button class="lang-toggle">عربي</button>
</header>

<main class="page">
  <div class="card" style="max-width:640px;margin:0 auto;">
    <h2 id="title">Rate Your Orders</h2>

    <form id="ratingsForm" method="POST" action="save_rating.php">
    <?php foreach($orders as $idx => $order): ?>
      <div class="card" style="margin-bottom:12px;padding:12px;">
        <h3>Order #<?= $order['id'] ?></h3>
        <p><?= $order['items'] ?></p>
        <input type="hidden" name="order_id[<?= $idx ?>]" value="<?= $order['id'] ?>">
        <div class="stars" data-index="<?= $idx ?>">
          <?php for($s=1; $s<=5; $s++): ?>
            <span data-s="<?= $s ?>" style="font-size:20px;color:#ccc;cursor:pointer;margin-right:6px;">★</span>
          <?php endfor; ?>
          <input type="hidden" name="rating[<?= $idx ?>]" value="0">
        </div>
      </div>
    <?php endforeach; ?>

      <div style="text-align:center;margin-top:12px;">
        <button class="btn" type="submit">Send Ratings</button>
      </div>
    </form>

  </div>


<!-- المودال -->
<div class="modal fade" id="thankYouModal" tabindex="-1" aria-labelledby="thankYouModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="thankYouModalLabel">Thank You!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Your feedback has been submitted successfully. 😊
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelector('.lang-toggle').addEventListener('click', function(){ window.CafeLang.toggle(); });

// التعامل مع النجوم
document.querySelectorAll('.stars').forEach(function(starDiv){
    let hiddenInput = starDiv.querySelector('input[type="hidden"]');
    starDiv.querySelectorAll('span').forEach(function(star){
        star.addEventListener('click', function(){
            let s = parseInt(this.dataset.s);
            hiddenInput.value = s;
            starDiv.querySelectorAll('span').forEach(function(sp,idx){
                sp.style.color = (idx < s ? '#FFD700' : '#ccc');
            });
        });
    });
});

// بعد إرسال الفورم بنجاح (مثلاً بعد redirect مع ?success=1)
<?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
  var thankModal = new bootstrap.Modal(document.getElementById('thankYouModal'), {
    backdrop: 'static', // لو عايزة المستخدم يقدر يغلق بالضغط على الخلفية خليها false
    keyboard: true       // يسمح باستخدام زر Esc للإغلاق
  });
  thankModal.show();
<?php endif; ?>


</script>

</body>
</html>
