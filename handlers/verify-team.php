<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['category']) || !isset($input['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit();
}

$category = $input['category'];
$id = intval($input['id']);

try {
    if ($category === 'bcc') {
        $stmt = $link->prepare("UPDATE bcc_regis SET status = 'verified' WHERE id = ?");
    } elseif ($category === 'paper') {
        $stmt = $link->prepare("UPDATE paper_regis SET status = 'verified' WHERE id = ?");
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid category']);
        exit();
    }

    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Team verified successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
    
    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$link->close();
?>