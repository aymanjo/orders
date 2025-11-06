<?php
$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

$stmt = $conn->prepare("
  SELECT 
    p.name, p.price, p.year_range, p.city, p.image, p.availability,
    m.name AS model, b.name AS brand,
    s.name AS shop_name, s.email, s.whatsapp
  FROM parts p
  JOIN models m ON p.model_id = m.id
  JOIN brands b ON m.brand_id = b.id
  JOIN shops s ON p.shop_id = s.id
  WHERE p.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$part = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تفاصيل القطعة</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; margin: 0; }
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
    .container {
      max-width: 800px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      display: flex;
      gap: 30px;
      align-items: center;
    }
    .container img {
      width: 200px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    .details {
      flex: 1;
      text-align: right;
    }
    .details h2 {
      margin: 0 0 15px;
      color: #b71c1c;
    }
    .details p {
      margin: 8px 0;
      font-size: 16px;
    }
    .availability {
      font-weight: bold;
      color: green;
    }
    .availability.unavailable { color: red; }
    .availability.requested { color: orange; }
    .contact a {
      display: inline-block;
      margin: 10px 8px 0 0;
      padding: 8px 14px;
      background-color: #b71c1c;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }
    .not-found {
      max-width: 600px;
      margin: 60px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: center;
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
</nav>

<?php if ($part): ?>
  <div class="container">
    <img src="uploads/<?= htmlspecialchars($part["image"]) ?>" alt="صورة القطعة">
    <div class="details">
      <h2>📦 <?= htmlspecialchars($part["name"]) ?> - <?= htmlspecialchars($part["price"]) ?>₪</h2>
      <p>🚗 <?= htmlspecialchars($part["brand"]) ?> <?= htmlspecialchars($part["model"]) ?> (<?= htmlspecialchars($part["year_range"]) ?>)</p>
      <p>📍 المدينة: <?= htmlspecialchars($part["city"]) ?></p>
      <p>🏪 المحل: <?= htmlspecialchars($part["shop_name"]) ?></p>
      <p>
        <span>🔄 التوفر:</span>
        <span class="availability <?= $part["availability"] == "غير متوفرة" ? "unavailable" : ($part["availability"] == "عند الطلب" ? "requested" : "") ?>">
          <?= htmlspecialchars($part["availability"]) ?>
        </span>
      </p>
      <div class="contact">
        <a href="mailto:<?= htmlspecialchars($part["email"]) ?>">📧 إيميل</a>
        <?php if (!empty($part["whatsapp"])): ?>
          <a href="https://wa.me/<?= htmlspecialchars($part["whatsapp"]) ?>" target="_blank">📱 واتساب</a>
        <?php endif; ?>
        <a href="request.php?part_id=<?= $id ?>">📝 طلب القطعة</a>
      </div>
    </div>
  </div>
<?php else: ?>
  <div class="not-found">
    <h2>❌ القطعة غير موجودة</h2>
    <p>تأكد من الرابط أو ابحث من جديد.</p>
  </div>
<?php endif; ?>

</body>
</html>
