<?php
session_start();
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST["email"];
  $stmt = $conn->prepare("SELECT id FROM shops WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows == 1) {
    $stmt->bind_result($shop_id);
    $stmt->fetch();
    $_SESSION["reset_shop_id"] = $shop_id;
    header("Location: reset-password.php");
    exit();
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
  <title>نسيت كلمة المرور</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; padding: 50px; text-align: center; }
    form { background: white; padding: 30px; border-radius: 8px; display: inline-block; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    input, button { margin: 10px auto; padding: 10px; width: 250px; border-radius: 5px; border: 1px solid #ccc; }
    button { background-color: #b71c1c; color: white; border: none; cursor: pointer; }
    .error { color: red; margin-top: 10px; font-weight: bold; }
  </style>
</head>
<body>

  <h2>🔐 نسيت كلمة المرور؟</h2>
  <form method="POST">
    <input type="email" name="email" placeholder="أدخل بريدك الإلكتروني" required>
    <button type="submit">متابعة</button>
    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
  </form>

</body>
</html>
