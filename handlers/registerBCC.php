<?php
require_once '../config/database.php';
// === Kirim Email Setelah Re-Registrasi ===
require '../phpmailer/PHPMailer.php';
require '../phpmailer/SMTP.php';
require '../phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Token validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['register_error'] = 'Invalid CSRF token.';
        header("Location: ../reregistration.php");
        exit();
    }

    // Escape and validate input
    $nama_tim = strtolower(trim($_POST['nama_tim']));
    $nama_leader = trim($_POST['nama_leader']);
    $kategori = $_POST['kategori'];
    
    // Validate category
    if ($kategori !== 'BCC') {
        $_SESSION['register_error'] = 'Invalid category for this handler.';
        header("Location: ../reregistration.php");
        exit();
    }
    
    // Validate team existence
    $stmt = $link->prepare("SELECT id_tim, nama_tim, nama_leader FROM tim_lolos WHERE LOWER(nama_tim) = ? AND nama_leader = ? AND kategori = ?");
    $stmt->bind_param("sss", $nama_tim, $nama_leader, $kategori);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $_SESSION['register_error'] = "Team not found in qualified teams list. Please check your team name, leader name, and category.";
        header("Location: ../reregistration.php");
        exit();
    }
    
    $team_data = $result->fetch_assoc();
    $id_tim = $team_data['id_tim'];
    $original_team_name = $team_data['nama_tim']; // For display purposes
    
    // Check if team already registered
    $checkStmt = $link->prepare("SELECT id_tim FROM registrasi_ulang WHERE id_tim = ?");
    $checkStmt->bind_param("i", $id_tim);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        $_SESSION['register_error'] = "Team has already been re-registered. Please check your registration status.";
        header("Location: ../reregistration.php?team=" . urlencode($_POST['nama_tim']) . "&leader=" . urlencode($_POST['nama_leader']) . "&category=" . urlencode($kategori));
        exit();
    }
    
    // Handle file upload
    $bukti_file = $_FILES['bukti_pembayaran'];
    $allowed_mime = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (empty($bukti_file['name'])) {
        $_SESSION['register_error'] = "Please upload payment proof file";
        header("Location: ../reregistration.php");
        exit();
    }
    
    if (!in_array($bukti_file['type'], $allowed_mime)) {
        $_SESSION['register_error'] = "Invalid file type. Please upload JPG, PNG, or PDF";
        header("Location: ../reregistration.php");
        exit();
    }
    
    if ($bukti_file['size'] > $max_size) {
        $_SESSION['register_error'] = "File size exceeds 5MB limit";
        header("Location: ../reregistration.php");
        exit();
    }
    
    // Create upload directory
    $upload_dir = '../uploads/reregistration/bcc/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Generate safe filename
    $file_extension = pathinfo($bukti_file['name'], PATHINFO_EXTENSION);
    $safe_team_name = preg_replace("/[^a-zA-Z0-9]/", "_", $nama_tim);
    $bukti_filename = $safe_team_name . '_bcc_payment_' . time() . '.' . $file_extension;
    $bukti_filepath = $upload_dir . $bukti_filename;
    
    if (!move_uploaded_file($bukti_file['tmp_name'], $bukti_filepath)) {
        $_SESSION['register_error'] = "Error uploading file. Please try again.";
        header("Location: ../reregistration.php");
        exit();
    }
    
    // Insert to database
    $insertStmt = $link->prepare("INSERT INTO registrasi_ulang (id_tim, bukti_pembayaran, status, tanggal_registrasi) VALUES (?, ?, 'pending', NOW())");
    $insertStmt->bind_param("is", $id_tim, $bukti_filename);
    
    if (!$insertStmt->execute()) {
        // Delete uploaded file if database insert fails
        if (file_exists($bukti_filepath)) {
            unlink($bukti_filepath);
        }
        $_SESSION['register_error'] = "Database error occurred: " . $insertStmt->error;
        header("Location: ../reregistration.php");
        exit();
    }
    
    // Get leader email for sending confirmation (assuming BCC has similar table structure)
    $emailStmt = $link->prepare("SELECT leader_email FROM bcc_regis WHERE team_name = ? AND leader_name = ?");
    $emailStmt->bind_param("ss", $original_team_name, $nama_leader);
    $emailStmt->execute();
    $emailResult = $emailStmt->get_result();
    $leader_email = null;
    
    if ($emailResult->num_rows > 0) {
        $leader_email = $emailResult->fetch_assoc()['leader_email'];
    }
    
    // Send confirmation email
    if ($leader_email) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bcc.decarbonizingindonesia@gmail.com';
            $mail->Password = 'ixjv wvfo hpqw vluf';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('bcc.decarbonizingindonesia@gmail.com', 'Decarbonizing Team');
            $mail->addAddress($leader_email, $nama_leader);

            $mail->isHTML(true);
            $mail->Subject = 'RE-REGISTRATION SUCCESSFUL - BUSINESS CASE COMPETITION 2025';
            $mail->Body = "
                Dear Decarbmates! ♻<br>
                Good day!<br><br>

                🎉 <strong>Congratulations!</strong><br>
                Your team <strong>$original_team_name</strong> has successfully completed the Re-Registration for the Business Case Competition 2025 Semifinal Round! Thank you for your continued commitment to our sustainable business future journey. 💼🌱<br><br>

                📌 <strong>Registration Details:</strong><br>
                • Team Name: $original_team_name<br>
                • Leader Name: $nama_leader<br>
                • Category: Business Case Competition<br>
                • Registration Status: Pending Review<br>
                • Registration Date: " . date('F j, Y g:i A') . "<br><br>

                📋 <strong>What's Next:</strong><br>
                1. Your registration is currently under review by our team<br>
                2. You will receive a confirmation email once your payment proof is verified<br>
                3. Stay connected with the Semifinal WhatsApp Group for important updates<br>
                4. Prepare for the business case presentation and analysis phase<br><br>

                🔗 <strong>Important Links:</strong><br>
                • BCC Semifinal WhatsApp Group: <a href='https://bit.ly/BCCSemifinal2025'>bit.ly/BCCSemifinal2025</a><br>
                • Framework Mastery Workshop: <a href='https://bit.ly/BusinessWorkshop2025'>bit.ly/BusinessWorkshop2025</a><br>
                • Competition Platform: <a href='https://decarbonizingindonesia.com'>decarbonizingindonesia.com</a><br><br>

                📅 <strong>Important Dates:</strong><br>
                • BCC Guidebook Launch: 12 August 2025<br>
                • Full Report Submission: 16-25 August 2025<br>

                📱 <strong>Need Help?</strong><br>
                Contact our BCC team:<br>
                • Sarah - 0821 9876 5432<br>
                • David - 0812 3456 7890<br><br>

                Thank you for being part of our mission to create sustainable business solutions for a decarbonized future! 💼🌍<br><br>

                Best regards,<br>
                <strong>Decarbonizing Team</strong><br>
                Business Case Competition 2025
            ";

            $mail->send();
            $_SESSION['email_sent'] = "Confirmation email sent to $leader_email";
        } catch (Exception $e) {
            error_log("Email gagal dikirim ke $leader_email: " . $mail->ErrorInfo);
            $_SESSION['email_error'] = "Registration successful, but failed to send confirmation email.";
        }
    }
    
    $_SESSION['register_success'] = "Re-registration for BCC category successful! Your registration is now pending review.";
    header("Location: ../reregistration.php?team=" . urlencode($_POST['nama_tim']) . "&leader=" . urlencode($_POST['nama_leader']) . "&category=" . urlencode($kategori));
    exit();

} else {
    $_SESSION['register_error'] = "Invalid request method.";
    header("Location: ../reregistration.php");
    exit();
}
?>