<?php
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) { die("DB error"); }

$term = $_GET["term"] ?? "";
if ($term === "") { echo "[]"; exit(); }

$stmt = $conn->prepare("SELECT DISTINCT name FROM parts WHERE name LIKE ? ORDER BY name LIMIT 10");
$like = "%$term%";
$stmt->bind_param("s", $like);
$stmt->execute();
$result = $stmt->get_result();

$suggestions = [];
while ($row = $result->fetch_assoc()) {
  $suggestions[] = $row["name"];
}
echo json_encode($suggestions);
