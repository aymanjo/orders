<?php
session_start();
$conn = new mysqli("localhost", "root", "", "qeta");
if (!isset($_SESSION["reset_shop_id"])) {
  header("Location: forgot-password.php");
  exit();
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $new_password = $_POST["new_password"];
  $confirm_password = $_POST["confirm_password"];

  if ($new_password !== $confirm_password) {
    $error = "❌ كلمتا المرور غير متطابقتين.";
  } elseif (strlen($new_password) < 6) {
    $error = "❌ كلمة المرور يجب أن تكون 6 أحرف على الأقل.";
  } else {
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $shop_id = $_SESSION["reset_shop_id"];

    $stmt = $conn->prepare("UPDATE shops SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashed, $shop_id);
    if ($stmt->execute()) {
      unset($_SESSION["reset_shop_id"]);
      $success = "✅ تم تعيين كلمة مرور جديدة بنجاح!";
    } else {
      $error = "❌ فشل في تحديث كلمة المرور.";
    }
    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعيين كلمة مرور جديدة</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; padding: 50px; text-align: center; }
    form { background: white; padding: 30px; border-radius: 8px; display: inline-block; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    input, button { margin: 10px auto; padding: 10px; width: 250px; border-radius: 5px; border: 1px solid #ccc; }
    button { background-color: #b71c1c; color: white; border: none; cursor: pointer; }
    .msg { margin-top: 15px; font-weight: bold; }
    .success { color: green; animation: fadeIn 1s ease-in-out; }
    .error { color: red; animation: shake 0.3s ease-in-out; }
    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }
    @keyframes shake {
      0% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      50% { transform: translateX(5px); }
      75% { transform: translateX(-5px); }
      100% { transform: translateX(0); }
    }
  </style>
</head>
<body>

  <h2>🔐 تعيين كلمة مرور جديدة</h2>

  <?php if ($success): ?>
    <div class="msg success"><?= $success ?></div>
    <a href="login.php" style="color:#b71c1c; text-decoration:none;">🔑 تسجيل الدخول الآن</a>
  <?php else: ?>
    <form method="POST">
      <input type="password" name="new_password" placeholder="كلمة المرور الجديدة" required>
      <input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>
      <button type="submit">حفظ</button>
      <?php if ($error): ?><div class="msg error"><?= $error ?></div><?php endif; ?>
    </form>
  <?php endif; ?>

</body>
</html>
