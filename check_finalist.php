<?php
require_once 'config/database.php';
header('Content-Type: application/json');

$team_name = $_POST['team_name'] ?? '';
$kategori = $_POST['kategori'] ?? '';

if (empty($team_name) || empty($kategori)) {
    echo json_encode(['is_finalist' => false, 'is_verified' => false]);
    exit();
}

// Check if team is in tim_final AND has verified registration
$stmt = $link->prepare("
    SELECT tf.id_tim, rf.status 
    FROM tim_final tf 
    LEFT JOIN registrasi_final rf ON tf.id_tim = rf.id_tim 
    WHERE tf.nama_tim = ? AND tf.kategori = ?
");
$stmt->bind_param("ss", $team_name, $kategori);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $team = $result->fetch_assoc();
    $is_verified = ($team['status'] === 'verified');
    echo json_encode([
        'is_finalist' => true, 
        'is_verified' => $is_verified,
        'registration_status' => $team['status'] ?? 'not_registered'
    ]);
} else {
    echo json_encode(['is_finalist' => false, 'is_verified' => false]);
}
?>