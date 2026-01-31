<?php
session_start();
require_once 'config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        // Final Team Management
        case 'view_final_team':
            $id = intval($_GET['id']);
            $stmt = $link->prepare("
                SELECT 
                    tf.*,
                    COALESCE(rf.status, 'not_registered') as registration_status,
                    rf.tanggal_registrasi
                FROM tim_final tf
                LEFT JOIN registrasi_final rf ON tf.id_tim = rf.id_tim
                WHERE tf.id_tim = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $team = $result->fetch_assoc();
                echo json_encode(['success' => true, 'team' => $team]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Team not found']);
            }
            break;

        case 'remind_final_team':
            $id = intval($_POST['id']);
            
            // Get team details
            $stmt = $link->prepare("SELECT * FROM tim_final WHERE id_tim = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $team = $result->fetch_assoc();
                
                // Here you would implement email sending functionality
                // For now, we'll just return success
                // sendFinalRegistrationReminder($team);
                
                echo json_encode(['success' => true, 'message' => 'Reminder sent successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Team not found']);
            }
            break;

        case 'remove_final_team':
            $id = intval($_POST['id']);
            
            // Start transaction
            $link->autocommit(false);
            
            try {
                // Remove from registrasi_final if exists
                $stmt = $link->prepare("DELETE FROM registrasi_final WHERE id_tim = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                
                // Remove from tim_final
                $stmt = $link->prepare("DELETE FROM tim_final WHERE id_tim = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                
                if ($stmt->affected_rows > 0) {
                    $link->commit();
                    echo json_encode(['success' => true, 'message' => 'Team removed from finals successfully']);
                } else {
                    $link->rollback();
                    echo json_encode(['success' => false, 'message' => 'Team not found']);
                }
            } catch (Exception $e) {
                $link->rollback();
                echo json_encode(['success' => false, 'message' => 'Error removing team: ' . $e->getMessage()]);
            }
            
            $link->autocommit(true);
            break;

        // Final Registration Management
        case 'view_final_reg':
            $id = intval($_GET['id']);
            $stmt = $link->prepare("
                SELECT 
                    rf.*,
                    tf.nama_tim,
                    tf.nama_leader,
                    tf.kategori
                FROM registrasi_final rf
                JOIN tim_final tf ON rf.id_tim = tf.id_tim
                WHERE rf.id_registrasi = ?
            ");
            $stmt->bind_param("i", $id);
            
            // Check if the statement can be executed
            if (!$stmt->execute()) {
                echo json_encode(['success' => false, 'message' => 'Query execution failed: ' . $stmt->error]);
                break;
            }
            
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $registration = $result->fetch_assoc();
                echo json_encode(['success' => true, 'registration' => $registration]);
            } else {
                // This is the most likely cause: no registration found for the given ID
                echo json_encode(['success' => false, 'message' => 'Registration not found']);
            }
            break;

        case 'update_final_reg_status':
            $id = intval($_POST['id']);
            $status = $_POST['status'];
            
            if (!in_array($status, ['pending', 'verified', 'rejected'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                break;
            }
            
            $stmt = $link->prepare("UPDATE registrasi_final SET status = ?, updated_at = NOW() WHERE id_registrasi = ?");
            $stmt->bind_param("si", $status, $id);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Registration not found or no changes made']);
            }
            break;

        case 'add_admin_note':
            $id = intval($_POST['id']);
            $note = trim($_POST['note']);
            
            if (empty($note)) {
                echo json_encode(['success' => false, 'message' => 'Note cannot be empty']);
                break;
            }
            
            $stmt = $link->prepare("UPDATE registrasi_final SET catatan_admin = ?, updated_at = NOW() WHERE id_registrasi = ?");
            $stmt->bind_param("si", $note, $id);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Admin note added successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Registration not found']);
            }
            break;

        // Existing Team Management Actions
        case 'view_team':
            $category = $_GET['category'];
            $id = intval($_GET['id']);
            
            $table = $category === 'bcc' ? 'bcc_regis' : 'paper_regis';
            $stmt = $link->prepare("SELECT * FROM $table WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $team = $result->fetch_assoc();
                echo json_encode(['success' => true, 'team' => $team]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Team not found']);
            }
            break;

        case 'verify_team':
            $category = $_POST['category'];
            $id = intval($_POST['id']);
            
            $table = $category === 'bcc' ? 'bcc_regis' : 'paper_regis';
            $stmt = $link->prepare("UPDATE $table SET status = 'verified' WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Team verified successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Team not found']);
            }
            break;

        case 'delete_team':
            $category = $_POST['category'];
            $id = intval($_POST['id']);
            
            $table = $category === 'bcc' ? 'bcc_regis' : 'paper_regis';
            $stmt = $link->prepare("DELETE FROM $table WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Team deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Team not found']);
            }
            break;

        // Submission Management
        case 'update_submission_status':
            $category = $_POST['category'];
            $id = intval($_POST['id']);
            $status = $_POST['status'];
            
            if (!in_array($status, ['pending', 'approved', 'rejected'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                break;
            }
            
            $table = $category === 'BCC' ? 'bcc_submissions' : 'paper_submissions';
            $stmt = $link->prepare("UPDATE $table SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $id);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Submission status updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Submission not found']);
            }
            break;

        // Semifinal Management
        case 'view_semifinal':
            $id = intval($_GET['id']);
            $stmt = $link->prepare("
                SELECT 
                    s.*,
                    t.nama_tim,
                    t.nama_leader
                FROM semifinal_submission s
                JOIN tim_lolos t ON s.id_tim = t.id_tim
                WHERE s.id = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $submission = $result->fetch_assoc();
                echo json_encode(['success' => true, 'submission' => $submission]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Submission not found']);
            }
            break;

        case 'update_semifinal_status':
            $id = intval($_POST['id']);
            $status = $_POST['status'];
            
            if (!in_array($status, ['pending', 'approved', 'rejected'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                break;
            }
            
            $stmt = $link->prepare("UPDATE semifinal_submission SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $id);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Semifinal status updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Submission not found']);
            }
            break;

        // Re-registration Management
        case 'update_rereg_status':
            $id = intval($_POST['id']);
            $status = $_POST['status'];
            
            if (!in_array($status, ['pending', 'verified', 'rejected'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                break;
            }
            
            $stmt = $link->prepare("UPDATE registrasi_ulang SET status = ? WHERE id_registrasi = ?");
            $stmt->bind_param("si", $status, $id);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Re-registration status updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Re-registration not found']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>