<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

header("Access-Control-Allow-Origin: *");

$conn = new mysqli("localhost", "root", "Beetle1110", "decarbonizing");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT team_name, university, leader_name, leader_email, submitted_at FROM paper_regis");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set header
$sheet->fromArray(['Team Name', 'University', 'Leader Name', 'Leader Email', 'Submitted At'], NULL, 'A1');

// Fill data
$row = 2;
while ($data = $result->fetch_assoc()) {
    $sheet->setCellValue("A{$row}", $data['team_name']);
    $sheet->setCellValue("B{$row}", $data['university']);
    $sheet->setCellValue("C{$row}", $data['leader_name']);
    $sheet->setCellValue("D{$row}", $data['leader_email']);
    $sheet->setCellValue("E{$row}", $data['submitted_at']);
    $row++;
}

// Output
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="paper_registrations.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
