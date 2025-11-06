<?php
session_start();
if (!isset($_SESSION["shop_id"])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$success = "";
$error = "";

// جلب الماركات
$brands = $conn->query("SELECT id, name FROM brands ORDER BY name ASC");

// قراءة الصور من مجلد logos/
$logo_files = array_filter(scandir("logos"), function($f) {
  return preg_match('/\.(png|jpg|jpeg|webp)$/i', $f);
});

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $brand_id = intval($_POST["brand_id"] ?? 0);
  $logo_name = basename($_POST["logo_name"] ?? "");

  if ($brand_id <= 0 || !in_array($logo_name, $logo_files)) {
    $error = "❌ تأكد من اختيار ماركة وصورة صحيحة.";
  } else {
    $stmt = $conn->prepare("UPDATE brands SET logo = ? WHERE id = ?");
    $stmt->bind_param("si", $logo_name, $brand_id);
    if ($stmt->execute()) {
      $success = "✅ تم ربط اللوجو بنجاح.";
    } else {
      $error = "❌ فشل في تحديث قاعدة البيانات.";
    }
    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعيين لوجو لماركة</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; text-align: center; }
    form { background: white; padding: 30px; margin: 40px auto; width: 360px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    select, button { display: block; margin: 10px auto; padding: 10px; width: 90%; border-radius: 5px; border: 1px solid #ccc; }
    button { background-color: #b71c1c; color: white; border: none; cursor: pointer; font-weight: bold; }
    .msg { margin-top: 15px; font-weight: bold; }
    .success { color: green; }
    .error { color: red; }
  </style>
</head>
<body>

<h2>🖼️ تعيين لوجو لماركة</h2>

<form method="POST">
  <select name="brand_id" required>
    <option value="">اختر ماركة</option>
    <?php foreach ($brands as $brand): ?>
      <option value="<?= $brand["id"] ?>"><?= htmlspecialchars($brand["name"]) ?></option>
    <?php endforeach; ?>
  </select>

  <select name="logo_name" required>
    <option value="">اختر صورة لوجو</option>
    <?php foreach ($logo_files as $file): ?>
      <option value="<?= $file ?>"><?= $file ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit">تحديث اللوجو</button>

  <?php if ($success): ?><div class="msg success"><?= $success ?></div><?php endif; ?>
  <?php if ($error): ?><div class="msg error"><?= $error ?></div><?php endif; ?>
</form>

</body>
</html>
