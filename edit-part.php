<?php
session_start();
if (!isset($_SESSION["shop_id"]) || (isset($_SESSION["is_admin"]) && $_SESSION["is_admin"])) {
  echo "🛑 هذه الصفحة مخصصة للمحلات فقط.";
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$shop_id = $_SESSION["shop_id"];
$part_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$success = "";
$error = "";

// جلب بيانات القطعة مع الموديل والماركة
$stmt = $conn->prepare("
  SELECT p.name, p.price, p.image, p.availability, m.name AS model, b.name AS brand
  FROM parts p
  JOIN models m ON p.model_id = m.id
  JOIN brands b ON m.brand_id = b.id
  WHERE p.id = ? AND p.shop_id = ?
");
$stmt->bind_param("ii", $part_id, $shop_id);
$stmt->execute();
$result = $stmt->get_result();
$part = $result->fetch_assoc();
$stmt->close();

if (!$part) {
  echo "❌ القطعة غير موجودة أو لا تنتمي لهذا المحل.";
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $price = floatval($_POST["price"]);
  $availability = $_POST["availability"] ?? "";

  if (
    $name === "" || $price <= 0 ||
    !in_array($availability, ["متوفرة", "غير متوفرة", "عند الطلب"])
  ) {
    $error = "❌ جميع الحقول مطلوبة ويجب اختيار حالة توفر صحيحة.";
  } else {
    $stmt = $conn->prepare("UPDATE parts SET name = ?, price = ?, availability = ? WHERE id = ? AND shop_id = ?");
    $stmt->bind_param("sdssi", $name, $price, $availability, $part_id, $shop_id);
    $stmt->execute();
    $stmt->close();

    if (isset($_FILES["new_image"]) && $_FILES["new_image"]["error"] === UPLOAD_ERR_OK) {
      $tmp = $_FILES["new_image"]["tmp_name"];
      $original = basename($_FILES["new_image"]["name"]);
      $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
      $allowed = ["jpg", "jpeg", "png", "webp"];

      if (in_array($ext, $allowed)) {
        $new_name = uniqid("part_") . "." . $ext;
        move_uploaded_file($tmp, "uploads/" . $new_name);
        $conn->query("UPDATE parts SET image = '$new_name' WHERE id = $part_id AND shop_id = $shop_id");
        $part["image"] = $new_name;
      } else {
        $error = "❌ صيغة الصورة غير مدعومة.";
      }
    }

    if (!$error) {
      $success = "✅ تم تحديث بيانات القطعة بنجاح.";
      $part["name"] = $name;
      $part["price"] = $price;
      $part["availability"] = $availability;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعديل قطعة</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; text-align: center; margin: 0; padding: 0; }
    nav {
      background: #b71c1c;
      padding: 10px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 14px;
      border-radius: 4px;
      transition: background 0.3s;
    }
    nav a:hover {
      background: #a31515;
    }
    form {
      background: white;
      padding: 30px;
      width: 340px;
      margin: 40px auto;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    input, select, button {
      display: block;
      margin: 10px auto;
      padding: 10px;
      width: 90%;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      background-color: #b71c1c;
      color: white;
      border: none;
      cursor: pointer;
      font-weight: bold;
    }
    img {
      max-width: 120px;
      margin: 10px auto;
      border-radius: 6px;
    }
    .msg {
      margin-top: 15px;
      font-weight: bold;
    }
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

<h2>✏️ تعديل بيانات القطعة</h2>

<form method="POST" enctype="multipart/form-data">
  <input type="text" name="name" value="<?= htmlspecialchars($part["name"]) ?>" placeholder="اسم القطعة" required>
  <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($part["price"]) ?>" placeholder="السعر (₪)" required>

  <select name="availability" required>
    <option value="">اختر حالة التوفر</option>
    <option value="متوفرة" <?= $part["availability"] == "متوفرة" ? "selected" : "" ?>>متوفرة</option>
    <option value="غير متوفرة" <?= $part["availability"] == "غير متوفرة" ? "selected" : "" ?>>غير متوفرة</option>
    <option value="عند الطلب" <?= $part["availability"] == "عند الطلب" ? "selected" : "" ?>>عند الطلب</option>
  </select>

  <label>الموديل: <?= htmlspecialchars($part["brand"]) ?> <?= htmlspecialchars($part["model"]) ?></label>

  <label>الصورة الحالية:</label>
  <img src="uploads/<?= htmlspecialchars($part["image"]) ?>" alt="صورة القطعة">

  <label>📤 رفع صورة جديدة (اختياري):</label>
  <input type="file" name="new_image" accept="image/*">

  <button type="submit">تحديث</button>

  <?php if ($success): ?><div class="msg success"><?= $success ?></div><?php endif; ?>
  <?php if ($error): ?><div class="msg error"><?= $error ?></div><?php endif; ?>
</form>

</body>
</html>
