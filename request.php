<?php
$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$part_id = isset($_GET["part_id"]) ? intval($_GET["part_id"]) : 0;
$success = "";
$error = "";

// جلب بيانات القطعة
$stmt = $conn->prepare("
  SELECT 
    p.name, p.price, p.year_range, p.city, p.image, p.availability, p.shop_id,
    m.name AS model, b.name AS brand,
    s.name AS shop_name
  FROM parts p
  JOIN models m ON p.model_id = m.id
  JOIN brands b ON m.brand_id = b.id
  JOIN shops s ON p.shop_id = s.id
  WHERE p.id = ?
");
$stmt->bind_param("i", $part_id);
$stmt->execute();
$result = $stmt->get_result();
$part = $result->fetch_assoc();
$stmt->close();

// معالجة الطلب
if ($_SERVER["REQUEST_METHOD"] == "POST" && $part) {
  $name = trim($_POST["name"]);
  $phone = trim($_POST["phone"]);
  $city = trim($_POST["city"]);
  $whatsapp = trim($_POST["whatsapp"]);
  $note = trim($_POST["note"]);
  $shop_id = intval($part["shop_id"]);

  if ($name === "" || $phone === "" || $city === "") {
    $error = "❌ الاسم ورقم الهاتف والموقع مطلوبين.";
  } else {
    $stmt = $conn->prepare("INSERT INTO orders (part_id, shop_id, customer_name, phone, city, whatsapp, note, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
    $stmt->bind_param("iisssss", $part_id, $shop_id, $name, $phone, $city, $whatsapp, $note);
   if ($stmt->execute()) {
  $order_id = $stmt->insert_id;
  $success = "✅ تم إرسال الطلب بنجاح. رقم تتبعك هو: $order_id<br>
  <a href='track-order.php?id=$order_id&phone=" . urlencode($phone) . "' style='color:#b71c1c;font-weight:bold;'>اضغط هنا لتتبع طلبك</a>";
}
 else {
      $error = "❌ فشل في إرسال الطلب.";
    }
    $stmt->close();
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>طلب القطعة</title>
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
      flex-wrap: wrap;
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
    }
    .availability.available { color: green; }
    .availability.unavailable { color: red; }
    .availability.requested { color: orange; }
    form {
      margin-top: 20px;
    }
    input, textarea {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-family: inherit;
    }
    button {
      padding: 10px 20px;
      background-color: #b71c1c;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }
    .msg { margin-top: 15px; font-weight: bold; }
    .success { color: green; }
    .error { color: red; }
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
      <h2>📝 طلب القطعة: <?= htmlspecialchars($part["name"]) ?></h2>
      <p>🚗 <?= htmlspecialchars($part["brand"]) ?> <?= htmlspecialchars($part["model"]) ?> (<?= htmlspecialchars($part["year_range"]) ?>)</p>
      <p>📍 المدينة: <?= htmlspecialchars($part["city"]) ?> | 🏪 المحل: <?= htmlspecialchars($part["shop_name"]) ?></p>
      <p>
        <span>🔄 التوفر:</span>
        <span class="availability <?= $part["availability"] == "غير متوفرة" ? "unavailable" : ($part["availability"] == "عند الطلب" ? "requested" : "available") ?>">
          <?= htmlspecialchars($part["availability"]) ?>
        </span>
      </p>

      <form method="POST">
        <input type="text" name="name" placeholder="اسمك الكامل" required>
        <input type="text" name="phone" placeholder="رقم الهاتف للتواصل" required>
        <input type="text" name="city" placeholder="المدينة أو القرية" required>
        <input type="text" name="whatsapp" placeholder="رقم واتساب (اختياري)">
        <textarea name="note" placeholder="ملاحظات إضافية (اختياري)"></textarea>
        <button type="submit">إرسال الطلب</button>
      </form>

      <?php if ($success): ?><div class="msg success"><?= $success ?></div><?php endif; ?>
      <?php if ($error): ?><div class="msg error"><?= $error ?></div><?php endif; ?>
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
