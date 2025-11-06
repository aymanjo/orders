<?php
session_start();
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST["email"];
  $password = $_POST["password"];

  $stmt = $conn->prepare("SELECT id, password, status, is_admin FROM shops WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 1) {
    $stmt->bind_result($shop_id, $hashed, $status, $is_admin);
    $stmt->fetch();

    if (password_verify($password, $hashed)) {
      if ($status !== "approved") {
        $error = "🛑 حسابك بانتظار موافقة الإدارة.";
      } else {
        $_SESSION["shop_id"] = $shop_id;
        $_SESSION["is_admin"] = $is_admin;

        if ($is_admin) {
          header("Location: admin-dashboard.php");
        } else {
          header("Location: dashboard.php");
        }
        exit();
      }
    } else {
      $error = "❌ كلمة المرور غير صحيحة.";
    }
  } else {
    $error = "❌ لا يوجد حساب بهذا البريد.";
  }

  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل دخول المحل</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f4; padding: 50px; text-align: center; }
    form { background: white; padding: 30px; border-radius: 8px; display: inline-block; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    input { display: block; margin: 10px auto; padding: 10px; width: 250px; border: 1px solid #ccc; border-radius: 5px; }
    button { padding: 10px 20px; background-color: #b71c1c; color: white; border: none; border-radius: 5px; cursor: pointer; }
    .error { color: red; margin-top: 10px; }
    nav {
      background: #b71c1c;
      padding: 10px 0;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    nav a {
      color: white;
      margin: 0 12px;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 15px;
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
  <a href="index.php">الرئيسية</a>
  <a href="search.php">استكشاف السوق</a>
</nav>

<h2 style="color:#b71c1c; margin-top:40px;">👋 أهلاً بك، سجّل دخولك لإدارة محلك</h2>
<h2>تسجيل دخول المحل</h2>

<form method="POST">
  <input type="email" name="email" placeholder="البريد الإلكتروني" required>
  <input type="password" name="password" placeholder="كلمة المرور" required>
  <button type="submit">دخول</button>
  <div style="margin-top: 10px;">
    <a href="forgot-password.php" style="color:#b71c1c; text-decoration: none;">نسيت كلمة المرور؟</a>
  </div>
  <?php if ($error): ?>
    <div class="error"><?= $error ?></div>
  <?php endif; ?>
</form>

</body>
</html>
