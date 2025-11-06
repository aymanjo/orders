<?php
session_start();
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $type = $_POST["type"];
  $name = trim($_POST["name"]);

  if ($name === "") {
    $error = "❌ يرجى إدخال اسم صالح.";
  } else {
    $table = "";
    if ($type === "brand") $table = "brands";
    elseif ($type === "model") $table = "models";
    elseif ($type === "city") $table = "cities";

    if ($table) {
      $stmt = $conn->prepare("INSERT INTO $table (name) VALUES (?)");
      $stmt->bind_param("s", $name);
      if ($stmt->execute()) {
        $success = "✅ تم إضافة '$name' إلى جدول $type.";
      } else {
        $error = "❌ فشل في الإضافة.";
      }
      $stmt->close();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إدارة القوائم</title>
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
    .box {
      background: white;
      padding: 30px;
      margin: 40px auto;
      width: 90%;
      max-width: 500px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: right;
    }
    select, input, button {
      width: 100%;
      padding: 10px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-family: inherit;
    }
    button {
      background-color: #b71c1c;
      color: white;
      font-weight: bold;
      cursor: pointer;
    }
    .msg {
      font-weight: bold;
      margin-bottom: 20px;
      padding: 10px;
      border-radius: 5px;
    }
    .success { background: #e8f5e9; color: green; }
    .error { background: #ffebee; color: #c62828; }
  </style>
</head>
<body>

<nav>
  <a href="dashboard.php">الرئيسية</a>
  <a href="manage-parts.php">القطع</a>
  <a href="orders.php">الطلبات</a>
  <a href="admin-lists.php">إدارة القوائم</a>
  <a href="logout.php">خروج</a>
</nav>

<div class="box">
  <h2>📋 إضافة ماركة أو موديل أو مدينة</h2>

  <?php if ($success): ?><div class="msg success"><?= $success ?></div><?php endif; ?>
  <?php if ($error): ?><div class="msg error"><?= $error ?></div><?php endif; ?>

  <form method="POST">
    <select name="type" required>
      <option value="">اختر نوع القائمة</option>
      <option value="brand">ماركة</option>
      <option value="model">موديل</option>
      <option value="city">مدينة</option>
    </select>

    <input type="text" name="name" placeholder="الاسم الجديد" required>
    <button type="submit">إضافة</button>
  </form>
</div>

</body>
</html>
