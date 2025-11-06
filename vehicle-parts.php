<?php
session_start();
if (!isset($_SESSION["shop_id"])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$shop_id = $_SESSION["shop_id"];
$vehicle_id = intval($_GET["vehicle_id"] ?? 0);

// جلب معلومات السيارة
$stmt = $conn->prepare("SELECT brand, model, year FROM vehicles WHERE id = ? AND shop_id = ?");
$stmt->bind_param("ii", $vehicle_id, $shop_id);
$stmt->execute();
$vehicle = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$vehicle) {
  echo "🚫 السيارة غير موجودة أو لا تنتمي لهذا المحل.";
  exit();
}

// جلب القطع المرتبطة
$stmt = $conn->prepare("SELECT id, name, price, image FROM parts WHERE vehicle_id = ?");
$stmt->bind_param("i", $vehicle_id);
$stmt->execute();
$parts = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>قطع <?= htmlspecialchars($vehicle["brand"]) ?> <?= htmlspecialchars($vehicle["model"]) ?> <?= $vehicle["year"] ?></title>
  <style>
    body { font-family: 'Segoe UI'; background: #f9f9f9; text-align: center; }
    h2 { margin-top: 30px; }
    form, table { margin: 20px auto; width: 90%; max-width: 600px; }
    input, button { padding: 10px; margin: 5px; width: 90%; border-radius: 5px; border: 1px solid #ccc; }
    button { background: #b71c1c; color: white; font-weight: bold; cursor: pointer; }
    table { border-collapse: collapse; width: 100%; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    th, td { padding: 10px; border-bottom: 1px solid #eee; }
    img { width: 50px; height: 50px; object-fit: contain; }
  </style>
</head>
<body>

<h2>🚗 <?= htmlspecialchars($vehicle["brand"]) ?> <?= htmlspecialchars($vehicle["model"]) ?> <?= $vehicle["year"] ?></h2>

<form method="POST" action="add-part.php" enctype="multipart/form-data">
  <input type="hidden" name="vehicle_id" value="<?= $vehicle_id ?>">
  <input type="text" name="name" placeholder="اسم القطعة" required>
  <input type="number" step="0.01" name="price" placeholder="السعر (₪)" required>
  <input type="file" name="image" accept="image/*">
  <button type="submit">➕ إضافة القطعة</button>
</form>

<h3>📦 القطع المدخلة:</h3>
<table>
  <tr>
    <th>الصورة</th>
    <th>الاسم</th>
    <th>السعر</th>
    <th>إجراءات</th>
  </tr>
  <?php while ($part = $parts->fetch_assoc()): ?>
    <tr>
      <td><img src="uploads/<?= htmlspecialchars($part["image"]) ?>" alt=""></td>
      <td><?= htmlspecialchars($part["name"]) ?></td>
      <td><?= number_format($part["price"], 2) ?> ₪</td>
      <td>
        <a href="edit-part.php?id=<?= $part["id"] ?>">✏️ تعديل</a> |
        <a href="delete-part.php?id=<?= $part["id"] ?>" onclick="return confirm('هل أنت متأكد من حذف القطعة؟')">🗑️ حذف</a>
      </td>
    </tr>
  <?php endwhile; ?>
</table>

</body>
</html>
