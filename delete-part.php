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
$part_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

// جلب اسم الصورة أولاً
$stmt = $conn->prepare("SELECT image FROM parts WHERE id = ? AND shop_id = ?");
$stmt->bind_param("ii", $part_id, $shop_id);
$stmt->execute();
$result = $stmt->get_result();
$part = $result->fetch_assoc();
$stmt->close();

if (!$part) {
  echo "❌ لا يمكن حذف هذه القطعة.";
  exit();
}

// حذف الصورة من السيرفر إذا موجودة
$image_path = "uploads/" . $part["image"];
if (is_file($image_path)) {
  unlink($image_path);
}

// حذف السجل من قاعدة البيانات
$stmt = $conn->prepare("DELETE FROM parts WHERE id = ? AND shop_id = ?");
$stmt->bind_param("ii", $part_id, $shop_id);
$stmt->execute();
$stmt->close();

// توجيه المستخدم بعد الحذف
header("Location: manage-parts.php");
exit();
