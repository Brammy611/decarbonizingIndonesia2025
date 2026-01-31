<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "Beetle1110", "decarbonizing");
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "Database connection failed"]);
  exit();
}

$result = $conn->query("SELECT id, team_name, university, leader_name, leader_major, leader_email, submitted_at, status FROM paper_regis ORDER BY submitted_at DESC");

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);
?>
