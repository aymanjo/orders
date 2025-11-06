<?php
session_start();
if (!isset($_SESSION["shop_id"])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$shop_id = $_SESSION["shop_id"];
$success = "";
$error = "";

// جلب بيانات المحل
$stmt = $conn->prepare("SELECT name, email FROM shops WHERE id = ?");
$stmt->bind_param("i", $shop_id);
$stmt->execute();
$stmt->bind_result($shop_name, $shop_email);
$stmt->fetch();
$stmt->close();

// تغيير كلمة المرور
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $new_password = trim($_POST["new_password"]);
  if (strlen($new_password) < 6) {
    $error = "❌ كلمة المرور يجب أن تكون 6 أحرف أو أكثر.";
  } else {
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $update = $conn->prepare("UPDATE shops SET password = ? WHERE id = ?");
    $update->bind_param("si", $hashed, $shop_id);
    if ($update->execute()) {
      $success = "✅ تم تغيير كلمة المرور بنجاح.";
    } else {
      $error = "❌ فشل في تحديث كلمة المرور.";
    }
    $update->close();
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الملف الشخصي</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; margin: 0; text-align: center; }
    nav { background: #b71c1c; padding: 10px; text-align: center; }
    nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
    .container { padding: 40px; }
    .info { background: white; padding: 20px; margin: 20px auto; width: 320px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    form { background: white; padding: 20px; margin: 20px auto; width: 320px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    input { display: block; margin: 10px auto; padding: 10px; width: 90%; border: 1px solid #ccc; border-radius: 5px; }
    button { padding: 10px 20px; background-color: #b71c1c; color: white; border: none; border-radius: 5px; cursor: pointer; }
    .msg { margin-top: 15px; font-weight: bold; }
    .success { color: green; }
    .error { color: red; }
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
  <h2>👤 الملف الشخصي</h2>

  <div class="info">
    <p><strong>اسم المحل:</strong> <?= htmlspecialchars($shop_name) ?></p>
    <p><strong>البريد الإلكتروني:</strong> <?= htmlspecialchars($shop_email) ?></p>
  </div>

</body>
</html>
