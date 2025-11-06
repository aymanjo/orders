<?php
session_start();
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال: " . $conn->connect_error);
}

// تحقق من صلاحية الأدمن
if (!isset($_SESSION["shop_id"])) {
  header("Location: auth.php");
  exit();
}
if (!isset($_SESSION["shop_id"]) || !isset($_SESSION["is_admin"]) || !$_SESSION["is_admin"]) {
  echo "🛑 هذه الصفحة مخصصة للإدارة فقط.";
  exit();
}
$shop_id = $_SESSION["shop_id"];
$stmt = $conn->prepare("SELECT is_admin FROM shops WHERE id = ?");
$stmt->bind_param("i", $shop_id);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$stmt->close();

if (!$is_admin) {
  echo "🛑 هذه الصفحة مخصصة للإدارة فقط.";
  exit();
}

// تنفيذ الإجراء
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["shop_id"], $_POST["action"])) {
  $target_id = intval($_POST["shop_id"]);
  $action = $_POST["action"] === "approve" ? "approved" : "rejected";
  $stmt = $conn->prepare("UPDATE shops SET status = ? WHERE id = ?");
  $stmt->bind_param("si", $action, $target_id);
  $stmt->execute();
  $stmt->close();
}

// جلب المحلات قيد المراجعة
$pending = $conn->query("SELECT id, name, email FROM shops WHERE status = 'pending'");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>مراجعة المحلات الجديدة</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; margin: 0; text-align: center; }
    nav {
      background: #b71c1c;
      padding: 10px 0;
      text-align: center;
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
      padding: 30px;
      max-width: 800px;
      margin: auto;
    }
    h2 { color: #b71c1c; margin-bottom: 20px; }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 10px;
      border: 1px solid #ccc;
    }
    th {
      background-color: #b71c1c;
      color: white;
    }
    form {
      display: inline;
    }
    button {
      padding: 6px 12px;
      margin: 0 4px;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }
    .approve { background-color: #2e7d32; color: white; }
    .reject { background-color: #c62828; color: white; }
  </style>
</head>
<body>

<nav>
  <a href="dashboard.php">الرئيسية</a>
  <a href="manage-parts.php">القطع</a>
  <a href="orders.php">الطلبات</a>
  <a href="profile.php">الملف الشخصي</a>
  <a href="logout.php">خروج</a>
</nav>

<div class="container">
  <h2>📋 مراجعة المحلات الجديدة</h2>

  <?php if ($pending->num_rows > 0): ?>
    <table>
      <tr>
        <th>اسم المحل</th>
        <th>البريد الإلكتروني</th>
        <th>الإجراء</th>
      </tr>
      <?php while ($shop = $pending->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($shop["name"]) ?></td>
          <td><?= htmlspecialchars($shop["email"]) ?></td>
          <td>
            <form method="POST">
              <input type="hidden" name="shop_id" value="<?= $shop["id"] ?>">
              <button type="submit" name="action" value="approve" class="approve">✅ قبول</button>
              <button type="submit" name="action" value="reject" class="reject">❌ رفض</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>لا يوجد محلات بانتظار المراجعة حالياً.</p>
  <?php endif; ?>
</div>

</body>
</html>
