<?php
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $password = $_POST["password"];
  $phone = trim($_POST["phone"]);
  $whatsapp = trim($_POST["whatsapp"]);

  if ($name === "" || $email === "" || strlen($password) < 6 || $phone === "" || $whatsapp === "") {
    $error = "❌ جميع الحقول مطلوبة وكلمة المرور يجب أن تكون 6 أحرف أو أكثر.";
  } else {
    $check = $conn->prepare("SELECT id FROM shops WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
      $error = "❌ هذا البريد مستخدم مسبقًا.";
    } else {
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $insert = $conn->prepare("INSERT INTO shops (name, email, password, phone, whatsapp) VALUES (?, ?, ?, ?, ?)");
      $insert->bind_param("sssss", $name, $email, $hashed, $phone, $whatsapp);
      if ($insert->execute()) {
        $success = "✅ تم تسجيل المحل بنجاح. يمكنك الآن تسجيل الدخول.";
      } else {
        $error = "❌ فشل في تسجيل المحل.";
      }
      $insert->close();
    }
    $check->close();
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل محل جديد</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; text-align: center; margin: 0; }
    form { background: white; padding: 30px; margin: 80px auto; width: 320px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    input { display: block; margin: 10px auto; padding: 10px; width: 90%; border: 1px solid #ccc; border-radius: 5px; }
    button { padding: 10px 20px; background-color: #b71c1c; color: white; border: none; border-radius: 5px; cursor: pointer; }
    .msg { margin-top: 10px; font-weight: bold; }
    .success { color: green; }
    .error { color: red; }
  </style>
</head>
<body>

<h2>🏪 تسجيل محل جديد</h2>

<form method="POST">
  <input type="text" name="name" placeholder="اسم المحل" required>
  <input type="email" name="email" placeholder="البريد الإلكتروني" required>
  <input type="password" name="password" placeholder="كلمة المرور (6 أحرف أو أكثر)" required>
  <input type="text" name="phone" placeholder="رقم الموبايل" required>
  <input type="text" name="whatsapp" placeholder="رقم واتساب" required>
  <button type="submit">تسجيل</button>
  <?php if ($success): ?><div class="msg success"><?= $success ?></div><?php endif; ?>
  <?php if ($error): ?><div class="msg error"><?= $error ?></div><?php endif; ?>
</form>

</body>
</html>
