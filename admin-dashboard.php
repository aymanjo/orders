<?php
session_start();
$conn = new mysqli("localhost", "root", "", "qeta");
if (!isset($_SESSION["shop_id"])) {
  header("Location: auth.php");
  exit();
}
if (!isset($_SESSION["shop_id"]) || !isset($_SESSION["is_admin"]) || !$_SESSION["is_admin"]) {
  echo "🛑 هذه الصفحة مخصصة للإدارة فقط.";
  exit();
}
// تحقق من صلاحية الأدمن
$shop_id = $_SESSION["shop_id"];
$stmt = $conn->prepare("SELECT name, is_admin FROM shops WHERE id = ?");
$stmt->bind_param("i", $shop_id);
$stmt->execute();
$stmt->bind_result($name, $is_admin);
$stmt->fetch();
$stmt->close();

if (!$is_admin) {
  echo "🛑 هذه الصفحة مخصصة للإدارة فقط.";
  exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة تحكم الأدمن</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; margin: 0; text-align: center; }
    nav {
      background: #b71c1c;
      padding: 10px 0;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    nav a {
      color: white;
      margin: 0 12px;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 14px;
      border-radius: 4px;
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
      width: 260px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: center;
    }
    .card h3 { margin-bottom: 10px; color: #b71c1c; }
    .card a {
      display: inline-block;
      margin-top: 10px;
      color: #b71c1c;
      font-weight: bold;
      text-decoration: none;
    }
    .card a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<nav>
  <a href="admin-dashboard.php">لوحة الأدمن</a>
  <a href="logout.php">خروج</a>
</nav>

<div class="container">
  <h2>👑 أهلاً بك يا مدير السوق، <?= htmlspecialchars($name) ?></h2>

  <div class="cards">
    <div class="card">
      <h3>مراجعة المحلات</h3>
      <a href="review-shops.php">🧾 عرض الطلبات المعلقة</a>
    </div>

    <div class="card">
      <h3>إدارة القطع</h3>
      <a href="manage-parts.php">🛠️ عرض كل القطع</a>
    </div>

    <div class="card">
      <h3>إدارة الطلبات</h3>
      <a href="orders.php">📦 عرض الطلبات</a>
    </div>

    <div class="card">
      <h3>استكشاف السوق</h3>
      <a href="search.php" target="_blank">🔍 تصفح السوق</a>
    </div>
  </div>
</div>

</body>
</html>
