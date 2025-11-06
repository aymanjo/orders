<?php
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$success = false;
$error = "";

$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$message = $_POST["message"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($name);
  $email = trim($email);
  $message = trim($message);

  if ($name && $email && $message) {
    $stmt = $conn->prepare("INSERT INTO messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $name, $email, $message);
    if ($stmt->execute()) {
      $success = true;
    } else {
      $error = "❌ فشل في إرسال الرسالة.";
    }
    $stmt->close();
  } else {
    $error = "❌ جميع الحقول مطلوبة.";
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تواصل معنا</title>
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
    input, textarea, button {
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
  <a href="index.php">الرئيسية</a>
  <a href="search.php">بحث عن قطعة</a>
  <a href="missing-request.php">طلب قطعة غير موجودة</a>
  <a href="contact.php">تواصل معنا</a>
  <a href="auth.php">تسجيل محل</a>
<a href="track-order.php">📦 تتبع الطلب</a>
</nav>

<div class="box">
  <h2>📬 تواصل معنا</h2>
  <p>إذا عندك اقتراح، استفسار، أو مشكلة، عبّي النموذج وسنرد عليك بأقرب وقت.</p>

  <?php if ($success): ?>
    <div class="msg success">✅ تم إرسال رسالتك بنجاح!</div>
  <?php elseif ($error): ?>
    <div class="msg error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="name" placeholder="اسمك الكامل" value="<?= htmlspecialchars($name) ?>" required>
    <input type="email" name="email" placeholder="البريد الإلكتروني" value="<?= htmlspecialchars($email) ?>" required>
    <textarea name="message" placeholder="رسالتك أو استفسارك" rows="5" required><?= htmlspecialchars($message) ?></textarea>
    <button type="submit">إرسال الرسالة</button>
  </form>
</div>

</body>
</html>
