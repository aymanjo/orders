<?php
session_start();
if (!isset($_SESSION["shop_id"])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$shop_id = $_SESSION["shop_id"];
$model_id = intval($_GET["model_id"] ?? 0);

// جلب اسم الموديل والماركة
$info = null;
$stmt = $conn->prepare("
  SELECT m.name AS model, b.name AS brand
  FROM models m
  JOIN brands b ON m.brand_id = b.id
  WHERE m.id = ?
");
if ($stmt) {
  $stmt->bind_param("i", $model_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $info = $result->fetch_assoc();
  $stmt->close();
}

if (!$info) {
  echo "🚫 الموديل غير موجود أو غير مرتبط بأي ماركة.";
  exit();
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $parts = $_POST["parts"] ?? [];

  foreach ($parts as $index => $part) {
    $name = trim($part["name"]);
    $year_range = trim($part["year_range"]);
    $price = floatval($part["price"]);
    $condition = $part["condition"] ?? "";
    $notes = trim($part["notes"]);
    $image = "";

    if (
      $name === "" || $year_range === "" || $price <= 0 ||
      !in_array($condition, ["جديدة", "مستعملة", "كلاهما"])
    ) {
      $error .= "❌ القطعة رقم " . ($index + 1) . ": جميع الحقول مطلوبة ويجب اختيار حالة صحيحة.<br>";
      continue;
    }

    if (!empty($_FILES["images"]["name"][$index])) {
      $tmp = $_FILES["images"]["tmp_name"][$index];
      $original = basename($_FILES["images"]["name"][$index]);
      $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
      $allowed = ["jpg", "jpeg", "png", "webp"];

      if (!in_array($ext, $allowed)) {
        $error .= "❌ القطعة رقم " . ($index + 1) . ": صيغة الصورة غير مدعومة.<br>";
        continue;
      }

      $new_name = uniqid("part_") . "." . $ext;
      $target = "uploads/" . $new_name;
      if (move_uploaded_file($tmp, $target)) {
        $image = $new_name;
      } else {
        $error .= "❌ القطعة رقم " . ($index + 1) . ": فشل في رفع الصورة.<br>";
        continue;
      }
    }

    $stmt = $conn->prepare("INSERT INTO parts (shop_id, model_id, name, year_range, `condition`, price, image, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissdsss", $shop_id, $model_id, $name, $year_range, $condition, $price, $image, $notes);
    $stmt->execute();
    $stmt->close();
  }

  if (!$error) {
    $success = "✅ تم إضافة جميع القطع بنجاح.";
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إضافة قطع لـ <?= htmlspecialchars($info["brand"]) ?> <?= htmlspecialchars($info["model"]) ?></title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; text-align: center; }
    form { background: white; padding: 30px; margin: 40px auto; width: 90%; max-width: 600px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .part-block { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; border-radius: 6px; background: #fafafa; position: relative; }
    input, select, textarea, button { display: block; margin: 10px auto; padding: 10px; width: 95%; border-radius: 5px; border: 1px solid #ccc; }
    button { background-color: #b71c1c; color: white; border: none; cursor: pointer; font-weight: bold; }
    .remove-btn { position: absolute; top: 10px; left: 10px; background: #999; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
    .msg { margin-top: 15px; font-weight: bold; }
    .success { color: green; }
    .error { color: red; }
  </style>
</head>
<body>

<div style="padding:15px;">
  <a href="dashboard.php" style="background:#b71c1c; color:white; padding:8px 14px; border-radius:6px; text-decoration:none; font-weight:bold;">
    ⬅️ رجوع
  </a>
</div>

<h2>➕ إضافة قطع لـ <?= htmlspecialchars($info["brand"]) ?> <?= htmlspecialchars($info["model"]) ?></h2>

<form method="POST" enctype="multipart/form-data" id="parts-form">
  <div id="parts-container">
    <!-- أول قطعة -->
    <div class="part-block">
      <input type="text" name="parts[0][name]" placeholder="اسم القطعة" required>
      <input type="text" name="parts[0][year_range]" placeholder="سنة السيارة (مثلاً: 2015–2018)" required>
      <input type="number" step="0.01" name="parts[0][price]" placeholder="السعر (₪)" required>
      <select name="parts[0][condition]" required>
        <option value="">اختر حالة القطعة</option>
        <option value="جديدة">جديدة</option>
        <option value="مستعملة">مستعملة</option>
        <option value="كلاهما">كلاهما</option>
      </select>
      <input type="file" name="images[]" accept="image/*">
      <textarea name="parts[0][notes]" placeholder="ملاحظات إضافية (اختياري)"></textarea>
    </div>
  </div>

  <button type="button" onclick="addPart()">➕ إضافة قطعة جديدة</button>
  <button type="submit">💾 حفظ جميع القطع</button>

  <?php if ($success): ?><div class="msg success"><?= $success ?></div><?php endif; ?>
  <?php if ($error): ?><div class="msg error"><?= $error ?></div><?php endif; ?>
</form>

<script>
let partIndex = 1;
function addPart() {
  const container = document.getElementById("parts-container");
  const block = document.createElement("div");
  block.className = "part-block";
  block.innerHTML = `
    <button type="button" class="remove-btn" onclick="this.parentElement.remove()">🗑️ حذف</button>
    <input type="text" name="parts[${partIndex}][name]" placeholder="اسم القطعة" required>
    <input type="text" name="parts[${partIndex}][year_range]" placeholder="سنة السيارة (مثلاً: 2015–2018)" required>
    <input type="number" step="0.01" name="parts[${partIndex}][price]" placeholder="السعر (₪)" required>
    <select name="parts[${partIndex}][condition]" required>
      <option value="">اختر حالة القطعة</option>
      <option value="جديدة">جديدة</option>
      <option value="مستعملة">مستعملة</option>
      <option value="كلاهما">كلاهما</option>
    </select>
    <input type="file" name="images[]" accept="image/*">
    <textarea name="parts[${partIndex}][notes]" placeholder="ملاحظات إضافية (اختياري)"></textarea>
  `;
  container.appendChild(block);
  partIndex++;
}
</script>

</body>
</html>
