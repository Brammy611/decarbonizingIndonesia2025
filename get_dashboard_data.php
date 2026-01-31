<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// DB config
$host = "localhost";
$user = "root";
$pass = "Beetle1110";
$dbname = "decarbonizing"; // Ganti nama DB

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "Database connection failed"]);
  exit();
}

// Query total registrations
$paperRegis = (int)$conn->query("SELECT COUNT(*) AS total FROM paper_regis")->fetch_assoc()['total'];
$bccRegis = (int)$conn->query("SELECT COUNT(*) AS total FROM bcc_regis")->fetch_assoc()['total'];

// Query total submissions
$paperSubs = (int)$conn->query("SELECT COUNT(*) AS total FROM paper_submissions")->fetch_assoc()['total'];
$bccSubs = (int)$conn->query("SELECT COUNT(*) AS total FROM bcc_submissions")->fetch_assoc()['total'];

// Query approved submissions
$approvedPapers = (int)$conn->query("SELECT COUNT(*) AS total FROM paper_submissions WHERE status = 'approved'")->fetch_assoc()['total'];
$approvedBCCs = (int)$conn->query("SELECT COUNT(*) AS total FROM bcc_submissions WHERE status = 'approved'")->fetch_assoc()['total'];

// Days to deadline (ubah sesuai kebutuhan)
$today = new DateTime();
$deadline = new DateTime("2025-08-31");
$daysToDeadline = (int)$today->diff($deadline)->format('%r%a');

// Kirim sebagai JSON
echo json_encode([
  "paperRegistrations" => $paperRegis,
  "paperSubmissions" => $paperSubs,
  "approvedPapers" => $approvedPapers,
  "bccRegistrations" => $bccRegis,
  "bccSubmissions" => $bccSubs,
  "approvedBCCs" => $approvedBCCs,
  "daysToDeadline" => $daysToDeadline
]);

$conn->close();
?>
