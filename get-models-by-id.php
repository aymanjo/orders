<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$brand_id = intval($_GET["brand_id"] ?? 0);
$models = [];

if ($brand_id) {
  $stmt = $conn->prepare("SELECT id, name FROM models WHERE brand_id = ? ORDER BY name ASC");
  $stmt->bind_param("i", $brand_id);
  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
    $models[] = [
      "id" => $row["id"],
      "name" => $row["name"]
    ];
  }

  $stmt->close();
}

echo json_encode($models);
