<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['category']) || !isset($input['id']) || !isset($input['status'])) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit();
}

$category = $input['category'];
$id = intval($input['id']);
$status = $input['status'];

// Validate status
if (!in_array($status, ['pending', 'approved', 'rejected'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit();
}

try {
    if ($category === 'BCC') {
        $stmt = $link->prepare("UPDATE bcc_submissions SET status = ? WHERE id = ?");
    } elseif ($category === 'Paper') {
        $stmt = $link->prepare("UPDATE paper_submissions SET status = ? WHERE id = ?");
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid category']);
        exit();
    }

    $stmt->bind_param('si', $status, $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Submission status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Submission not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
    
    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$link->close();
?>