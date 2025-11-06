<?php
session_start();
if (!isset($_SESSION["shop_id"])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$step = isset($_GET["brand_id"]) ? "model" : "brand";
$brand_id = intval($_GET["brand_id"] ?? 0);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>اختيار السيارة</title>
  <style>
    body { font-family: 'Segoe UI'; background: #f9f9f9; text-align: center; margin: 0; }
    h2 { margin-top: 30px; color: #b71c1c; }
    .grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; padding: 20px; }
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

<nav>
  <a href="dashboard.php">لوحة التحكم</a>
  <a href="manage-parts.php">القطع</a>
  <a href="orders.php">الطلبات</a>
  <a href="shop-missing.php">طلبات نادرة</a>
  <a href="profile.php">الملف الشخصي</a>
  <a href="logout.php">خروج</a>
</nav>

<div style="text-align:right; padding:15px;">
  <a href="dashboard.php" style="text-decoration:none; color:#b71c1c; font-weight:bold;">
    ⬅️ رجوع إلى لوحة التحكم
  </a>
</div>

<?php if ($step === "brand"): ?>
  <h2>🚗 اختر ماركة السيارة</h2>
  <div class="grid">
    <?php
    $brands = $conn->query("SELECT id, name, logo FROM brands ORDER BY name ASC");
    while ($brand = $brands->fetch_assoc()):
    ?>
      <a class="card" href="?brand_id=<?= $brand["id"] ?>">
        <img src="logos/<?= htmlspecialchars($brand["logo"]) ?>" alt="<?= htmlspecialchars($brand["name"]) ?>">
        <div><?= htmlspecialchars($brand["name"]) ?></div>
      </a>
    <?php endwhile; ?>
  </div>

<?php else: ?>
  <?php
  $stmt = $conn->prepare("SELECT name FROM brands WHERE id = ?");
  $stmt->bind_param("i", $brand_id);
  $stmt->execute();
  $stmt->bind_result($brand_name);
  $stmt->fetch();
  $stmt->close();
  ?>
  <h2>🚗 اختر موديل من <?= htmlspecialchars($brand_name) ?></h2>
  <div class="grid">
    <?php
    $stmt = $conn->prepare("SELECT MIN(id) AS id, name FROM models WHERE brand_id = ? GROUP BY name ORDER BY name ASC");
    $stmt->bind_param("i", $brand_id);
    $stmt->execute();
    $models = $stmt->get_result();
    while ($model = $models->fetch_assoc()):
    ?>
      <a class="card" href="add-part.php?model_id=<?= $model["id"] ?>">
        <div><?= htmlspecialchars($model["name"]) ?></div>
      </a>
    <?php endwhile; ?>
    <?php $stmt->close(); ?>
  </div>
<?php endif; ?>

</body>
</html>
