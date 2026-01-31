<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "Beetle1110", "decarbonizing");
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "Connection failed"]);
  exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];
$status = $data['status'];

if (!in_array($status, ['approved', 'rejected'])) {
  http_response_code(400);
  echo json_encode(["error" => "Invalid status"]);
  exit();
}

$conn->query("UPDATE paper_regis SET status = '$status' WHERE id = $id");
echo json_encode(["success" => true]);
