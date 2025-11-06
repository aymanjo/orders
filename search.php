<?php
session_start();
$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$brands = $conn->query("SELECT name FROM brands ORDER BY name ASC");
$models = $conn->query("SELECT name FROM models ORDER BY name ASC");
$cities = $conn->query("SELECT name FROM cities ORDER BY name ASC");
$currentYear = date("Y");
$years = range($currentYear, 1990);

$conditions = [];
$params = [];
$types = "";
$filtered = false;

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["search"])) {
  $filtered = true;

  if (!empty($_GET["brand"])) {
    $conditions[] = "b.name = ?";
    $params[] = $_GET["brand"];
    $types .= "s";
  }
  if (!empty($_GET["model"])) {
    $conditions[] = "m.name = ?";
    $params[] = $_GET["model"];
    $types .= "s";
  }
  if (!empty($_GET["year_from"]) && !empty($_GET["year_to"])) {
    $conditions[] = "CAST(SUBSTRING_INDEX(p.year_range, '-', 1) AS UNSIGNED) <= ? AND CAST(SUBSTRING_INDEX(p.year_range, '-', -1) AS UNSIGNED) >= ?";
    $params[] = $_GET["year_to"];
    $params[] = $_GET["year_from"];
    $types .= "ii";
  }
  if (!empty($_GET["city"])) {
    $conditions[] = "p.city = ?";
    $params[] = $_GET["city"];
    $types .= "s";
  }
  if (!empty($_GET["type"])) {
    $conditions[] = "p.name LIKE ?";
    $params[] = "%" . $_GET["type"] . "%";
    $types .= "s";
  }
  if (!empty($_GET["min_price"])) {
    $conditions[] = "p.price >= ?";
    $params[] = $_GET["min_price"];
    $types .= "d";
  }
  if (!empty($_GET["max_price"])) {
    $conditions[] = "p.price <= ?";
    $params[] = $_GET["max_price"];
    $types .= "d";
  }

  $query = "SELECT 
              p.id, p.name, b.name AS brand, m.name AS model, p.year_range, p.city, p.price, p.shop_id, p.image, p.availability,
              s.name AS shop_name, s.email, s.whatsapp
            FROM parts p
            JOIN models m ON p.model_id = m.id
            JOIN brands b ON m.brand_id = b.id
            JOIN shops s ON p.shop_id = s.id";

  if (count($conditions) > 0) {
    $query .= " WHERE " . implode(" AND ", $conditions);
  }

  $query .= " ORDER BY p.id DESC";

  $stmt = $conn->prepare($query);
  if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);
  }
  $stmt->execute();
  $result = $stmt->get_result();
  $parts = $result->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
} else {
  $result = $conn->query("SELECT 
    p.id, p.name, b.name AS brand, m.name AS model, p.year_range, p.city, p.price, p.shop_id, p.image, p.availability,
    s.name AS shop_name, s.email, s.whatsapp
    FROM parts p
    JOIN models m ON p.model_id = m.id
    JOIN brands b ON m.brand_id = b.id
    JOIN shops s ON p.shop_id = s.id
    ORDER BY p.id DESC
    LIMIT 50");
  $parts = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>بحث عن قطع الغيار</title>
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
    nav a:hover { background: #a31515; }
    h1, h2 { color: #b71c1c; margin-top: 20px; }
    .search-bar {
      background: white;
      padding: 15px;
      margin: 20px auto;
      width: 95%;
      max-width: 700px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: space-between;
    }
    .search-bar select, .search-bar input {
      flex: 1 1 150px;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .search-bar button {
      padding: 10px 20px;
      background-color: #b71c1c;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }
    .results {
      margin: 30px auto;
      width: 95%;
      max-width: 900px;
    }
    .part {
      display: flex;
      gap: 20px;
      align-items: center;
      background: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }
    .part img {
      width: 140px;
      height: auto;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    .details {
      text-align: right;
      flex: 1;
    }
    .details h3 {
      margin: 0 0 10px;
      color: #b71c1c;
    }
    .details p {
      margin: 6px 0;
      font-size: 15px;
    }
    .availability {
      font-weight: bold;
    }
    .availability.available { color: green; }
    .availability.unavailable { color: red; }
    .availability.requested { color: orange; }
    .no-results {
      font-weight: bold;
      color: #555;
      margin-top: 30px;
    }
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

<h1>🔍 ابحث عن القطعة المناسبة</h1>

<form class="search-bar" method="GET">
  <select name="brand">
    <option value="">الماركة</option>
    <?php while ($row = $brands->fetch_assoc()): ?>
      <option value="<?= htmlspecialchars($row["name"]) ?>"><?= htmlspecialchars($row["name"]) ?></option>
    <?php endwhile; ?>
  </select>

  <select name="model" id="model">
    <option value="">الموديل</option>
    <?php while ($row = $models->fetch_assoc()): ?>
      <option value="<?= htmlspecialchars($row["name"]) ?>"><?= htmlspecialchars($row["name"]) ?></option>
    <?php endwhile; ?>
  </select>

  <select name="year_from">
    <option value="">من سنة</option>
    <?php foreach ($years as $year): ?>
      <option value="<?= $year ?>"><?= $year ?></option>
    <?php endforeach; ?>
  </select>

  <select name="year_to">
    <option value="">إلى سنة</option>
    <?php foreach ($years as $year): ?>
      <option value="<?= $year ?>"><?= $year ?></option>
    <?php endforeach; ?>
  </select>

  <select name="city" id="city">
    <option value="">المدينة</option>
  </select>

  <input type="text" name="type" placeholder="نوع القطعة" list="partSuggestions">
  <input type="number" name="min_price" placeholder="السعر الأدنى">
  <input type="number" name="max_price" placeholder="السعر الأقصى">
  <button type="submit" name="search">🔍 بحث</button>
  <a href="search.php" style="margin-top:10px; display:inline-block; color:#b71c1c; font-weight:bold;">🔄 إعادة تعيين الفلاتر</a>
</form>

<h2 style="margin-top:30px;">
  <?= $filtered ? "🔍 نتائج البحث المطابقة" : "🆕 أحدث القطع المعروضة من المحلات" ?>
</h2>

<div class="results">
<?php if (isset($parts) && count($parts) > 0): ?>
  <?php foreach ($parts as $row): ?>
    <div class="part">
      <img src="uploads/<?= htmlspecialchars($row["image"]) ?>" alt="صورة القطعة">
      <div class="details">
        <h3><?= htmlspecialchars($row["name"]) ?> - <?= htmlspecialchars($row["price"]) ?>₪</h3>
        <p>🚗 <?= htmlspecialchars($row["brand"]) ?> <?= htmlspecialchars($row["model"]) ?> (<?= htmlspecialchars($row["year_range"]) ?>)</p>
        <p>📍 <?= htmlspecialchars($row["city"]) ?> | 🏪 <?= htmlspecialchars($row["shop_name"]) ?></p>
        <?php if (!empty($row["availability"])): ?>
          <p>
            <span class="availability <?= $row["availability"] == "متوفرة" ? "available" : ($row["availability"] == "غير متوفرة" ? "unavailable" : "requested") ?>">
              🟢 <?= htmlspecialchars($row["availability"]) ?>
            </span>
          </p>
        <?php endif; ?>
        <p>
          <a href="part.php?id=<?= $row["id"] ?>" style="color:#b71c1c; font-weight:bold;">📦 عرض التفاصيل</a>
          <?php if (!isset($_SESSION["shop_id"]) || $_SESSION["shop_id"] != $row["shop_id"]): ?>
            | <a href="request.php?part_id=<?= $row["id"] ?>">📝 طلب القطعة</a>
          <?php else: ?>
            | <span style="color:gray;">🛑 لا يمكنك طلب قطعة من محلك</span>
          <?php endif; ?>
          <?php if (!empty($row["whatsapp"])): ?>
            | <a href="https://wa.me/<?= htmlspecialchars($row["whatsapp"]) ?>" target="_blank">📱 واتساب</a>
          <?php endif; ?>
          | <a href="mailto:<?= htmlspecialchars($row["email"]) ?>">📧 إيميل</a>
        </p>
      </div>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <div class="no-results">❌ لا توجد نتائج مطابقة. يمكنك <a href="missing-request.php">طلب قطعة غير موجودة</a>.</div>
<?php endif; ?>
</div>

<datalist id="partSuggestions"></datalist>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const input = document.querySelector('input[name="type"]');
  const datalist = document.getElementById("partSuggestions");

  input.addEventListener("input", function () {
    fetch("suggest-parts.php?term=" + encodeURIComponent(input.value))
      .then(res => res.json())
      .then(data => {
        datalist.innerHTML = "";
        data.forEach(name => {
          const option = document.createElement("option");
          option.value = name;
          datalist.appendChild(option);
        });
      });
  });

  const brandSelect = document.querySelector('select[name="brand"]');
  const modelSelect = document.querySelector('select[name="model"]');
  brandSelect.addEventListener("change", function () {
    const brandName = this.value;
    modelSelect.innerHTML = '<option>جاري التحميل...</option>';
    fetch("get-models-by-brand.php?brand=" + encodeURIComponent(brandName))
      .then(res => res.json())
      .then(data => {
        modelSelect.innerHTML = '<option value="">الموديل</option>';
        data.forEach(model => {
          const option = document.createElement("option");
          option.value = model.name;
          option.textContent = model.name;
          modelSelect.appendChild(option);
        });
      });
  });

  const citySelect = document.querySelector('select[name="city"]');
  fetch("get-cities.php")
    .then(res => res.json())
    .then(data => {
      citySelect.innerHTML = '<option value="">المدينة</option>';
      data.forEach(city => {
        const option = document.createElement("option");
        option.value = city.name;
        option.textContent = city.name;
        citySelect.appendChild(option);
      });
    });
});
</script>

</body>
</html>
