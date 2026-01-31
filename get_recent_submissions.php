<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "Beetle1110", "decarbonizing");
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "DB connection failed"]);
  exit();
}

$data = [];

// Ambil 5 submission terbaru dari paper
$paper = $conn->query("SELECT team_name, submitted_at, status FROM paper_submissions ORDER BY submitted_at DESC LIMIT 5");
while ($row = $paper->fetch_assoc()) {
  $data[] = [
    "type" => "Paper",
    "team" => $row["team_name"],
    "submitted_at" => $row["submitted_at"],
    "status" => $row["status"]
  ];
}

// Ambil 5 submission terbaru dari bcc
$bcc = $conn->query("SELECT team_name, submitted_at, status FROM bcc_submissions ORDER BY submitted_at DESC LIMIT 5");
while ($row = $bcc->fetch_assoc()) {
  $data[] = [
    "type" => "BCC",
    "team" => $row["team_name"],
    "submitted_at" => $row["submitted_at"],
    "status" => $row["status"]
  ];
}

// Urutkan campuran data berdasarkan tanggal
usort($data, function ($a, $b) {
  return strtotime($b["submitted_at"]) - strtotime($a["submitted_at"]);
});

echo json_encode(array_slice($data, 0, 5));
?>
