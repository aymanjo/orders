<?php
$conn = new mysqli("localhost", "root", "", "qeta");
$conn->set_charset("utf8mb4");

$res = $conn->query("SELECT DISTINCT name FROM cities ORDER BY name ASC");
$cities = [];
while ($row = $res->fetch_assoc()) {
  $cities[] = $row;
}

header("Content-Type: application/json");
echo json_encode($cities, JSON_UNESCAPED_UNICODE);
