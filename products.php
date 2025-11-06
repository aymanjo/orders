<?php
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$sql = "SELECT * FROM parts WHERE status = 'available' ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo '<div class="card">';
    echo '<img src=\"https://images.unsplash.com/photo-1617531653332-3c5f3b6e0e3c\" alt=\"قطعة\">';
    echo '<h3>' . htmlspecialchars($row["name"]) . ' ' . htmlspecialchars($row["brand"]) . ' ' . htmlspecialchars($row["model"]) . ' ' . htmlspecialchars($row["year"]) . '</h3>';
    echo '<p><strong>الفئة:</strong> ' . htmlspecialchars($row["category"]) . '</p>';
    echo '<p><strong>السعر:</strong> ' . htmlspecialchars($row["price"]) . ' شيكل</p>';
    echo '<p><strong>المدينة:</strong> ' . htmlspecialchars($row["city"]) . '</p>';
    echo '<button onclick=\"alert(\'تم إرسال طلبك!\')\">اطلب الآن</button>';
    echo '</div>';
  }
} else {
  echo "<p>❌ لا توجد قطع متوفرة حالياً.</p>";
}

$conn->close();
?>
