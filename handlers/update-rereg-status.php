<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

// Validasi session admin
if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Ambil dan decode JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validasi parameter
if (!isset($input['id']) || !isset($input['status'])) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit();
}

$id = intval($input['id']);
$status = strtolower(trim($input['status']));

// Validasi status
$allowedStatuses = ['pending', 'verified', 'rejected'];
if (!in_array($status, $allowedStatuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status value']);
    exit();
}

try {
    // Update status di tabel registrasi_ulang
    $stmt = $link->prepare("UPDATE registrasi_ulang SET status = ? WHERE id_registrasi = ?");
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error while updating']);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$link->close();
?>
