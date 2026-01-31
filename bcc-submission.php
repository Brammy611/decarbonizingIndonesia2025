<?php
require_once 'config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $team_name = $_POST['team_name'];
    $leader_name = $_POST['leader_name'];
    $post_link = $_POST['post_link'];
    
    // Check if team exists in database
    $stmt = $link->prepare("SELECT * FROM bcc_regis WHERE team_name = ? AND leader_name = ?");
    $stmt->bind_param("ss", $team_name, $leader_name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        header('Location: bcc-registration.php?error=team_not_found');
        exit();
    }

    // Handle file uploads
    $originality_file = $_FILES['originality_file'];
    $infographic_file = $_FILES['infographic_file'];
    
    $upload_dir = 'uploadsbcc/bcc_submissions/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $originality_filename = $team_name . '_originality_' . time() . '.pdf';
    $infographic_filename = $team_name . '_infographic_' . time() . '.pdf';

    if (move_uploaded_file($originality_file['tmp_name'], $upload_dir . $originality_filename) &&
        move_uploaded_file($infographic_file['tmp_name'], $upload_dir . $infographic_filename)) {
        
        $stmt = $link->prepare("INSERT INTO bcc_submissions (team_name, leader_name, originality_file, post_link, infographic_file, submitted_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $team_name, $leader_name, $originality_filename, $post_link, $infographic_filename);
        
        if ($stmt->execute()) {
            header('Location: bcc-submission.php?success=1');
            exit();
        }
    }
    
    header('Location: bcc-submission.php?error=upload_failed');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BCC Submission - Decarbo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/registration.css">
</head>
<body>
    <?php require_once 'includes/navbar.php'; ?>

    <section class="registration-section">
        <div class="container">
            <h2 class="text-center text-dark">Business Case Competition Submission</h2>
            
            <div class="modal fade" id="registrationModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Team Not Registered</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Your team name or leader name is not registered in our system.</p>
                            <p>Please register your team first to submit your work.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <a href="bcc-registration.php" class="btn btn-primary">Register Now</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-container">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Please ensure your Team Name and Leader Name match exactly as registered (including capitalization and spaces).
                </div>
            
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?php 
                        if ($_GET['error'] === 'team_not_found') {
                            echo '<script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    var modal = new bootstrap.Modal(document.getElementById("registrationModal"));
                                    modal.show();
                                });
                            </script>';
                        } else {
                            echo 'Error uploading files. Please try again.';
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">
                        Submission successful! Thank you for participating.
                    </div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-section">
                        <div class="mb-3">
                            <label for="team_name" class="form-label">Team Name*</label>
                            <input type="text" class="form-control" id="team_name" name="team_name" required>
                        </div>

                        <div class="mb-3">
                            <label for="leader_name" class="form-label">Team Leader Name*</label>
                            <input type="text" class="form-control" id="leader_name" name="leader_name" required>
                        </div>

                        <div class="mb-3">
                            <label for="originality_file" class="form-label">Statement of Originality (PDF)*</label>
                            <input type="file" class="form-control" id="originality_file" name="originality_file" accept=".pdf" required>
                            <div class="form-text">Maximum file size: 10MB</div>
                        </div>

                        <div class="mb-3">
                            <label for="post_link" class="form-label">Social Media Post Link*</label>
                            <input type="url" class="form-control" id="post_link" name="post_link" required>
                            <div class="form-text">Please provide the link to your social media post</div>
                        </div>

                        <div class="mb-3">
                            <label for="infographic_file" class="form-label">Infographic File (PDF)*</label>
                            <input type="file" class="form-control" id="infographic_file" name="infographic_file" accept=".pdf" required>
                            <div class="form-text">Maximum file size: 10MB</div>
                        </div>
                        <div class="mb-3">
                            <div class="submission-status">
                                <?php
                                // Fetch submission status
                                $statusQuery = $link->prepare("SELECT status FROM bcc_submissions WHERE team_name = ? AND leader_name = ? ORDER BY submitted_at DESC LIMIT 1");
                                $statusQuery->bind_param("ss", $team_name, $leader_name);
                                $statusQuery->execute();
                                $statusResult = $statusQuery->get_result();
                                
                                if ($statusResult->num_rows > 0) {
                                    $status = $statusResult->fetch_assoc()['status'];
                                    $statusClass = [
                                        'pending' => 'warning',
                                        'verified' => 'success',
                                        'rejected' => 'danger'
                                    ];
                                    $statusText = [
                                        'pending' => 'Pending Review',
                                        'verified' => 'Submission Verified',
                                        'rejected' => 'Submission Rejected'
                                    ];
                                    echo '<div class="alert alert-' . $statusClass[$status] . ' mb-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Submission Status: ' . $statusText[$status] . '
                                          </div>';
                                }
                                ?>
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>