<?php
$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$brand = $_GET["brand"] ?? "";

$stmt = $conn->prepare("SELECT DISTINCT m.name FROM models m JOIN brands b ON m.brand_id = b.id WHERE b.name = ? ORDER BY m.name ASC");

$stmt->bind_param("s", $brand);
$stmt->execute();
$res = $stmt->get_result();

$models = [];
while ($row = $res->fetch_assoc()) {
  $models[] = $row;
}

header("Content-Type: application/json");
echo json_encode($models, JSON_UNESCAPED_UNICODE);
