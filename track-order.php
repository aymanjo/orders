<?php
$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$order = null;
$order_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$phone = isset($_GET["phone"]) ? trim($_GET["phone"]) : "";

if ($order_id > 0 && $phone !== "") {
  $stmt = $conn->prepare("
    SELECT o.created_at, o.status, o.note, o.whatsapp,
           p.name, p.price, p.image,
           m.name AS model, b.name AS brand,
           s.name AS shop_name
    FROM orders o
    JOIN parts p ON o.part_id = p.id
    JOIN models m ON p.model_id = m.id
    JOIN brands b ON m.brand_id = b.id
    JOIN shops s ON p.shop_id = s.id
    WHERE o.id = ? AND o.phone = ?
    LIMIT 1
  ");
  $stmt->bind_param("is", $order_id, $phone);
  $stmt->execute();
  $result = $stmt->get_result();
  $order = $result->fetch_assoc();
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تتبع الطلب</title>
  <style>
    body { font-family: 'Segoe UI'; background: #f4f4f4; margin: 0; text-align: center; }
    h2 { margin: 30px 0; color: #b71c1c; }
    form { margin: 20px auto; max-width: 400px; }
    input { width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 5px; border: 1px solid #ccc; }
    button { padding: 10px 20px; background: #b71c1c; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
    .card {
      background: white;
      margin: 20px auto;
      max-width: 600px;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: right;
    }
    .card img { width: 100%; max-height: 160px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
    .card p { margin: 6px 0; font-size: 15px; }
    .status.pending { color: orange; font-weight: bold; }
    .status.approved { color: green; font-weight: bold; }
    .status.rejected { color: red; font-weight: bold; }
    .note { font-style: italic; color: #555; }
  </style>
</head>
<body>

<h2>📦 تتبع حالة طلبك</h2>

<form method="GET">
  <input type="text" name="id" placeholder="رقم التتبع" required>
  <input type="text" name="phone" placeholder="رقم الهاتف" required>
  <button type="submit">🔍 عرض الطلب</button>
</form>

<?php if ($order): ?>
  <div class="card">
    <img src="uploads/<?= htmlspecialchars($order["image"]) ?>" alt="صورة القطعة">
    <p><strong><?= htmlspecialchars($order["name"]) ?> - <?= htmlspecialchars($order["price"]) ?>₪</strong></p>
    <p>الماركة: <?= htmlspecialchars($order["brand"]) ?> | الموديل: <?= htmlspecialchars($order["model"]) ?></p>
    <p>المحل: <?= htmlspecialchars($order["shop_name"]) ?></p>
    <?php if ($order["whatsapp"]): ?>
      <p>📱 واتسابك: <?= htmlspecialchars($order["whatsapp"]) ?></p>
    <?php endif; ?>
    <p>📅 تاريخ الطلب: <?= htmlspecialchars($order["created_at"]) ?></p>
    <?php if ($order["note"]): ?>
      <p class="note">📝 <?= nl2br(htmlspecialchars($order["note"])) ?></p>
    <?php endif; ?>
    <p class="status <?= $order["status"] ?>">
      الحالة: <?= $order["status"] === "pending" ? "قيد المراجعة" : ($order["status"] === "approved" ? "مقبول ✅" : "مرفوض ❌") ?>
    </p>
  </div>
<?php elseif ($order_id && $phone): ?>
  <p style="margin-top:20px;">❌ لا يوجد طلب مطابق لهذا الرقم والهاتف.</p>
<?php endif; ?>

</body>
</html>
