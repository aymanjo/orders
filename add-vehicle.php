<?php
session_start();
if (!isset($_SESSION["shop_id"])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$shop_id = $_SESSION["shop_id"];
$success = "";
$error = "";

// جلب الماركات والمدن
$brands = $conn->query("SELECT id, name FROM brands ORDER BY name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $brand_id = intval($_POST["brand"]);
  $model_id = intval($_POST["model"]);
  $year = intval($_POST["year"]);

  if (!$brand_id || !$model_id || !$year) {
    $error = "❌ جميع الحقول مطلوبة.";
  } else {
    // جلب اسم الماركة والموديل
    $stmt = $conn->prepare("SELECT name FROM brands WHERE id = ?");
    $stmt->bind_param("i", $brand_id);
    $stmt->execute();
    $stmt->bind_result($brand_name);
    $stmt->fetch();
    $stmt->close();

    $stmt = $conn->prepare("SELECT name FROM models WHERE id = ?");
    $stmt->bind_param("i", $model_id);
    $stmt->execute();
    $stmt->bind_result($model_name);
    $stmt->fetch();
    $stmt->close();

    // حفظ السيارة
    $stmt = $conn->prepare("INSERT INTO vehicles (shop_id, brand, model, year) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $shop_id, $brand_name, $model_name, $year);
    if ($stmt->execute()) {
      $vehicle_id = $stmt->insert_id;
      header("Location: vehicle-parts.php?vehicle_id=" . $vehicle_id);
      exit();
    } else {
      $error = "❌ فشل في إضافة السيارة.";
    }
    $stmt->close();
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إضافة سيارة</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; text-align: center; }
    form { background: white; padding: 30px; margin: 40px auto; width: 340px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    select, input, button { display: block; margin: 10px auto; padding: 10px; width: 90%; border-radius: 5px; border: 1px solid #ccc; }
    button { background-color: #b71c1c; color: white; border: none; cursor: pointer; font-weight: bold; }
    .msg { margin-top: 15px; font-weight: bold; }
    .error { color: red; animation: shake 0.3s ease-in-out; }
    @keyframes shake {
      0% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      50% { transform: translateX(5px); }
      75% { transform: translateX(-5px); }
      100% { transform: translateX(0); }
    }
  </style>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const brandSelect = document.getElementById("brand");
      const modelSelect = document.getElementById("model");

      brandSelect.addEventListener("change", function () {
        const brandId = this.value;
        modelSelect.innerHTML = '<option>جاري التحميل...</option>';

        fetch("get-models-by-id.php?brand_id=" + brandId)
          .then(res => res.json())
          .then(data => {
            modelSelect.innerHTML = '<option value="">اختر الموديل</option>';
            data.forEach(model => {
              const option = document.createElement("option");
              option.value = model.id;
              option.textContent = model.name;
              modelSelect.appendChild(option);
            });
          });
      });
    });
  </script>
</head>
<body>

<h2>🚗 إضافة سيارة جديدة</h2>

<form method="POST">
  <select name="brand" id="brand" required>
    <option value="">اختر الماركة</option>
    <?php while ($row = $brands->fetch_assoc()): ?>
      <option value="<?= $row["id"] ?>"><?= $row["name"] ?></option>
    <?php endwhile; ?>
  </select>

  <select name="model" id="model" required>
    <option value="">اختر الموديل</option>
    <!-- يتم تعبئته ديناميكيًا -->
  </select>

  <select name="year" required>
    <option value="">اختر السنة</option>
    <?php for ($y = 1995; $y <= 2025; $y++): ?>
      <option value="<?= $y ?>"><?= $y ?></option>
    <?php endfor; ?>
  </select>

  <button type="submit">➕ إضافة السيارة</button>
  <?php if ($error): ?><div class="msg error"><?= $error ?></div><?php endif; ?>
</form>

</body>
</html>
