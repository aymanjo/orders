<?php
session_start();
if (!isset($_SESSION["shop_id"])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

// جلب الماركات
$brands = $conn->query("SELECT id, name, logo FROM brands ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>اختر ماركة السيارة</title>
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
    .card img { width: 60px; height: 60px; object-fit: contain; margin-bottom: 5px; }
  </style>
</head>
<body>

<h2>🚗 اختر ماركة السيارة</h2>

<div class="grid">
  <?php while ($brand = $brands->fetch_assoc()): ?>
    <a class="card" href="select-model.php?brand_id=<?= $brand["id"] ?>">
      <img src="logos/<?= htmlspecialchars($brand["logo"]) ?>" alt="<?= htmlspecialchars($brand["name"]) ?>">
      <div><?= htmlspecialchars($brand["name"]) ?></div>
    </a>
  <?php endwhile; ?>
</div>

</body>
</html>
