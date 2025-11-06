<?php
session_start();
if (!isset($_SESSION["shop_id"])) {
  header("Location: auth.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$shop_id = $_SESSION["shop_id"];
$shop_name = $conn->query("SELECT name FROM shops WHERE id = $shop_id")->fetch_assoc()["name"] ?? "محلك";
$parts_count = $conn->query("SELECT COUNT(*) AS total FROM parts WHERE shop_id = $shop_id")->fetch_assoc()["total"];
$orders_count = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE shop_id = $shop_id")->fetch_assoc()["total"];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة التحكم</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; margin: 0; text-align: center; }
    nav {
      background: #b71c1c;
      padding: 10px 0;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    nav a {
      color: white;
      margin: 0 12px;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 14px;
      border-radius: 4px;
      transition: background 0.3s;
    }
    nav a:hover {
      background: #a31515;
    }
    .container {
      padding: 40px 20px;
      max-width: 800px;
      margin: auto;
    }
    h2 { color: #b71c1c; margin-bottom: 30px; }
    .cards {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }
    .card {
      background: white;
      padding: 20px;
      width: 280px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: center;
    }
    .card h3 { margin-bottom: 10px; color: #b71c1c; }
    .card p {
      font-size: 18px;
      font-weight: bold;
      margin: 10px 0;
    }
    .card a {
      color: #b71c1c;
      text-decoration: none;
      font-weight: bold;
    }
    .card a:hover {
      text-decoration: underline;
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

<div class="container">
  <h2>👋 أهلاً بك يا <?= htmlspecialchars($shop_name) ?> في لوحة التحكم</h2>

  <div class="cards">
    <div class="card">
  <h3>إدخال قطع جديدة</h3>
  <p><a href="choose-brand-model.php">➕ أضف قطع حسب السيارة</a></p>
</div>

    <div class="card">
      <h3>عدد القطع المضافة</h3>
      <p><?= $parts_count ?></p>
    </div>

    <div class="card">
      <h3>عدد الطلبات الواردة</h3>
      <p><?= $orders_count ?></p>
    </div>

    <div class="card">
      <h3>استكشاف السوق</h3>
      <p><a href="search.php" target="_blank">🔍 تصفح القطع المعروضة</a></p>
    </div>
  </div>
</div>

</body>
</html>
