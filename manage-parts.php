<?php
session_start();
if (!isset($_SESSION["shop_id"]) || (isset($_SESSION["is_admin"]) && $_SESSION["is_admin"])) {
  echo "🛑 هذه الصفحة مخصصة للمحلات فقط.";
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$shop_id = $_SESSION["shop_id"];
$parts = [];

$query = "SELECT 
            p.id, p.name, p.price, p.image,
            b.name AS brand,
            m.name AS model
          FROM parts p
          JOIN models m ON p.model_id = m.id
          JOIN brands b ON m.brand_id = b.id
          WHERE p.shop_id = ?
          ORDER BY p.id DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $shop_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
  $parts[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إدارة القطع</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; margin: 0; text-align: center; }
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
    nav a:hover {
      background: #a31515;
    }
    h2 { margin: 30px 0; color: #b71c1c; }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      padding: 20px;
      max-width: 1000px;
      margin: auto;
    }
    .card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: right;
    }
    .card img {
      max-width: 100%;
      max-height: 150px;
      border-radius: 6px;
      margin-bottom: 10px;
    }
    .card h3 { margin: 5px 0; color: #333; }
    .card p { margin: 3px 0; color: #555; font-size: 14px; }
    .card .actions {
      margin-top: 10px;
      display: flex;
      justify-content: space-between;
    }
    .card a {
      background: #b71c1c;
      color: white;
      padding: 6px 12px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 14px;
    }
    .card a:hover {
      background: #a31515;
    }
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

<h2>📦 القطع الخاصة بمحلّك</h2>

<div class="grid">
  <?php foreach ($parts as $part): ?>
    <div class="card">
      <img src="uploads/<?= htmlspecialchars($part["image"]) ?>" alt="صورة القطعة">
      <h3><?= htmlspecialchars($part["name"]) ?></h3>
      <p>الماركة: <?= htmlspecialchars($part["brand"]) ?></p>
      <p>الموديل: <?= htmlspecialchars($part["model"]) ?></p>
      <p>السعر: <?= htmlspecialchars($part["price"]) ?> ₪</p>
      <div class="actions">
        <a href="edit-part.php?id=<?= $part["id"] ?>">تعديل</a>
        <a href="delete-part.php?id=<?= $part["id"] ?>" onclick="return confirm('هل أنت متأكد من حذف القطعة؟')">حذف</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

</body>
</html>
