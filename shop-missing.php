<?php
session_start();
$shop_id = $_SESSION["shop_id"] ?? null;
if (!$shop_id) {
  die("🚫 يجب تسجيل الدخول كمحل.");
}

$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM missing_requests ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>طلبات الزبائن على قطع غير موجودة</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; text-align: center; }
    table { width: 95%; margin: 30px auto; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background-color: #b71c1c; color: white; }
    .btn { padding: 6px 12px; background: #4caf50; color: white; border-radius: 4px; text-decoration: none; font-weight: bold; }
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
<h2>🛠️ طلبات الزبائن على قطع غير موجودة</h2>

<?php if ($result->num_rows > 0): ?>
  <table>
    <tr>
      <th>الماركة</th>
      <th>الموديل</th>
      <th>السنة</th>
      <th>نوع القطعة</th>
      <th>الاسم</th>
      <th>الهاتف</th>
      <th>ملاحظة</th>
      <th>تاريخ الطلب</th>
      <th>إجراء</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row["brand"]) ?></td>
        <td><?= htmlspecialchars($row["model"]) ?></td>
        <td><?= htmlspecialchars($row["year"]) ?></td>
        <td><?= htmlspecialchars($row["type"]) ?></td>
        <td><?= htmlspecialchars($row["name"]) ?></td>
        <td><?= htmlspecialchars($row["phone"]) ?></td>
        <td><?= nl2br(htmlspecialchars($row["note"])) ?></td>
        <td><?= $row["created_at"] ?></td>
        <td><a href="add-part.php?from_request=<?= $row["id"] ?>" class="btn">➕ وفر القطعة</a></td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php else: ?>
  <p>لا توجد طلبات حالياً.</p>
<?php endif; ?>

</body>
</html>
