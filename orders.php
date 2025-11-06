<?php
session_start();
if (!isset($_SESSION["shop_id"]) || (isset($_SESSION["is_admin"]) && $_SESSION["is_admin"])) {
  echo "🛑 هذه الصفحة مخصصة للمحلات فقط.";
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$shop_id = $_SESSION["shop_id"];
$orders = [];

$result = $conn->query("
  SELECT o.id, o.status, o.created_at, o.customer_name, o.phone, o.note,
         p.name, p.price, p.image,
         m.name AS model, b.name AS brand
  FROM orders o
  JOIN parts p ON o.part_id = p.id
  JOIN models m ON p.model_id = m.id
  JOIN brands b ON m.brand_id = b.id
  WHERE p.shop_id = $shop_id
  ORDER BY o.id DESC
");

while ($row = $result->fetch_assoc()) {
  $orders[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>طلبات القطع</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; margin: 0; }
    nav {
      background: #b71c1c;
      padding: 10px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 14px;
      border-radius: 4px;
      transition: background 0.3s;
    }
    nav a:hover { background: #a31515; }
    h2 { margin: 30px 0; color: #b71c1c; text-align: center; }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      padding: 20px;
      max-width: 1000px;
      margin: auto;
    }
    .card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: right;
    }
    .card img {
      width: 100%;
      max-height: 160px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
    }
    .card h3 {
      margin: 5px 0;
      color: #b71c1c;
      font-size: 18px;
    }
    .card p {
      margin: 4px 0;
      color: #444;
      font-size: 15px;
    }
    .status {
      margin-top: 10px;
      font-weight: bold;
    }
    .status.pending { color: #f57c00; }
    .status.approved { color: #2e7d32; }
    .status.rejected { color: #c62828; }
    .actions {
      margin-top: 10px;
    }
    .actions a {
      margin-left: 10px;
      font-weight: bold;
      text-decoration: none;
    }
    .actions a.approve { color: green; }
    .actions a.reject { color: red; }
  </style>
</head>
<body>

<nav>
  <a href="dashboard.php">الرئيسية</a>
  <a href="manage-parts.php">القطع</a>
  <a href="orders.php">الطلبات</a>
  <a href="shop-missing.php">طلبات نادرة</a>
  <a href="profile.php">الملف الشخصي</a>
  <a href="logout.php">خروج</a>
</nav>

<h2>📮 الطلبات الواردة على قطعك</h2>

<div class="grid">
  <?php foreach ($orders as $order): ?>
    <div class="card">
      <img src="uploads/<?= htmlspecialchars($order["image"]) ?>" alt="صورة القطعة">
      <h3><?= htmlspecialchars($order["name"]) ?> - <?= htmlspecialchars($order["price"]) ?>₪</h3>
      <p>الماركة: <?= htmlspecialchars($order["brand"]) ?></p>
      <p>الموديل: <?= htmlspecialchars($order["model"]) ?></p>
      <p>تاريخ الطلب: <?= htmlspecialchars($order["created_at"]) ?></p>
      <p>الزبون: <?= htmlspecialchars($order["customer_name"]) ?></p>
      <p>📞 الهاتف: <?= htmlspecialchars($order["phone"]) ?></p>
      <?php if ($order["note"]): ?>
        <p>📝 ملاحظة: <?= nl2br(htmlspecialchars($order["note"])) ?></p>
      <?php endif; ?>

      <div class="status <?= $order["status"] ?>">
        الحالة: <?= $order["status"] === "pending" ? "قيد المراجعة" : ($order["status"] === "approved" ? "مقبول ✅" : "مرفوض ❌") ?>
      </div>

      <?php if ($order["status"] === "pending"): ?>
        <div class="actions">
          <a href="update-order.php?id=<?= $order["id"] ?>&status=approved" class="approve">✅ قبول</a>
          <a href="update-order.php?id=<?= $order["id"] ?>&status=rejected" class="reject">❌ رفض</a>
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>

</body>
</html>
