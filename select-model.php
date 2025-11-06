<?php
session_start();
if (!isset($_SESSION["shop_id"])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$brand_id = intval($_GET["brand_id"] ?? 0);

// جلب اسم الماركة
$stmt = $conn->prepare("SELECT name FROM brands WHERE id = ?");
$stmt->bind_param("i", $brand_id);
$stmt->execute();
$stmt->bind_result($brand_name);
$stmt->fetch();
$stmt->close();

// جلب الموديلات المرتبطة
$stmt = $conn->prepare("SELECT id, name FROM models WHERE brand_id = ? ORDER BY name ASC");
$stmt->bind_param("i", $brand_id);
$stmt->execute();
$models = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>موديلات <?= htmlspecialchars($brand_name) ?></title>
  <style>
    body { font-family: 'Segoe UI'; background: #f9f9f9; text-align: center; }
    h2 { margin-top: 30px; }
    .grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; padding: 20px; }
    .card {
      width: 120px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      padding: 10px;
      text-align: center;
      cursor: pointer;
      transition: transform 0.2s;
      text-decoration: none;
      color: black;
    }
    .card:hover { transform: scale(1.05); }
  </style>
</head>
<body>

<h2>🚗 اختر موديل من <?= htmlspecialchars($brand_name) ?></h2>

<div class="grid">
  <?php while ($model = $models->fetch_assoc()): ?>
    <a class="card" href="add-part.php?model_id=<?= $model["id"] ?>">
      <div><?= htmlspecialchars($model["name"]) ?></div>
    </a>
  <?php endwhile; ?>
</div>

</body>
</html>
