<?php
session_start();
if (!isset($_SESSION["shop_id"]) || (isset($_SESSION["is_admin"]) && $_SESSION["is_admin"])) {
  echo "🛑 هذه الصفحة مخصصة للمحلات فقط.";
  exit();
}

$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$shop_id = $_SESSION["shop_id"];
$order_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$new_status = isset($_GET["status"]) ? $_GET["status"] : "";

$allowed = ["approved", "rejected"];
if (!in_array($new_status, $allowed)) {
  echo "❌ حالة غير صالحة.";
  exit();
}

// تأكد إن الطلب يخص المحل
$stmt = $conn->prepare("
  SELECT o.id
  FROM orders o
  JOIN parts p ON o.part_id = p.id
  WHERE o.id = ? AND p.shop_id = ?
");
$stmt->bind_param("ii", $order_id, $shop_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if ($result->num_rows === 0) {
  echo "❌ لا يمكنك تعديل هذا الطلب.";
  exit();
}

// تحديث الحالة
$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param("si", $new_status, $order_id);
$stmt->execute();
$stmt->close();

header("Location: orders.php");
exit();
