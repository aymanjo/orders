<?php
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$brand = $_GET["brand"] ?? "";
$model = $_GET["model"] ?? "";
$success = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $brand = trim($_POST["brand"]);
  $model = trim($_POST["model"]);
  $year = intval($_POST["year"]);
  $type = trim($_POST["type"]);
  $name = trim($_POST["name"]);
  $phone = trim($_POST["phone"]);
  $note = trim($_POST["note"]);

  if ($brand && $model && $year && $type && $name && $phone) {
    $stmt = $conn->prepare("INSERT INTO missing_requests (brand, model, year, type, name, phone, note, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssissss", $brand, $model, $year, $type, $name, $phone, $note);
    if ($stmt->execute()) {
      $success = true;
    } else {
      $error = "❌ حدث خطأ أثناء إرسال الطلب.";
    }
    $stmt->close();
  } else {
    $error = "❌ جميع الحقول مطلوبة ما عدا الملاحظة.";
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>طلب قطعة غير موجودة</title>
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
    input, textarea, select, button {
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
  <h2>🛠️ طلب قطعة غير موجودة</h2>
  <p>إذا لم تجد القطعة المطلوبة، عبّي النموذج وسنحاول توفيرها عبر المحلات المسجلة.</p>

  <?php if ($success): ?>
    <div class="msg success">✅ تم إرسال الطلب! سنحاول توفير القطعة بأقرب وقت ونتواصل معك.</div>
  <?php elseif ($error): ?>
    <div class="msg error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="brand" placeholder="الماركة" value="<?= htmlspecialchars($brand) ?>" required>
    <input type="text" name="model" placeholder="الموديل" value="<?= htmlspecialchars($model) ?>" required>
    <input type="number" name="year" placeholder="السنة (مثلاً: 2015)" required>
    <input type="text" name="type" placeholder="نوع القطعة (مثلاً: دينمو)" required>
    <input type="text" name="name" placeholder="اسمك الكامل" required>
    <input type="tel" name="phone" placeholder="رقم الهاتف" required pattern="[0-9]{6,15}">
    <textarea name="note" placeholder="ملاحظة أو تفاصيل إضافية (اختياري)" rows="4"></textarea>
    <button type="submit">إرسال الطلب</button>
  </form>
</div>

</body>
</html>
