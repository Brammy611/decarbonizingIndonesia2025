<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "Beetle1110", "decarbonizing");
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "DB error"]);
  exit();
}

$id = intval($_GET['id']);
$query = $conn->query("SELECT * FROM paper_regis WHERE id = $id");

if ($row = $query->fetch_assoc()) {
  echo json_encode($row);
} else {
  echo json_encode(["error" => "Not found"]);
}
