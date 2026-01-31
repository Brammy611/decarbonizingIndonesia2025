<?php
require_once 'config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tim = $_POST['nama_tim'];
    $kategori = $_POST['kategori'];
    
    // Validate team qualification and re-registration
    $stmt = $link->prepare("
        SELECT t.*, r.id_registrasi 
        FROM tim_lolos t 
        LEFT JOIN registrasi_ulang r ON t.id_tim = r.id_tim 
        WHERE t.nama_tim = ? AND t.kategori = ?
    ");
    $stmt->bind_param("ss", $nama_tim, $kategori);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $error = "Team not found in qualified teams list";
    } else {
        $team = $result->fetch_assoc();
        if (!$team['id_registrasi']) {
            $error = "Team has not completed re-registration";
        } else {
            // Handle file upload
            $file = $_FILES['submission_file'];
            $allowed_types = ['application/pdf'];
            $max_size = 10 * 1024 * 1024; // 10MB

            if (!in_array($file['type'], $allowed_types)) {
                $error = "Only PDF files are allowed";
            } elseif ($file['size'] > $max_size) {
                $error = "File size must not exceed 10MB";
            } else {
                // Check if team is verified finalist
                $finalist_check = $link->prepare("
                    SELECT tf.id_tim, rf.status 
                    FROM tim_final tf 
                    LEFT JOIN registrasi_final rf ON tf.id_tim = rf.id_tim 
                    WHERE tf.id_tim = ?
                ");
                $finalist_check->bind_param("i", $team['id_tim']);
                $finalist_check->execute();
                $finalist_result = $finalist_check->get_result();
                
                $is_verified_finalist = false;
                if ($finalist_result->num_rows > 0) {
                    $finalist_data = $finalist_result->fetch_assoc();
                    $is_verified_finalist = ($finalist_data['status'] === 'verified');
                }
                
                // Determine upload directory and table
                if ($is_verified_finalist) {
                    $upload_dir = 'uploads/finalist_submissions/';
                    $table_type = 'finalist';
                } else {
                    $upload_dir = 'uploads/semifinal/';
                    $table_type = 'semifinal';
                }
                
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $filename = time() . '_' . $file['name'];
                
                if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
                    if ($table_type === 'finalist') {
                        // Handle Canva link for verified finalists
                        $canva_link = $_POST['canva_link'] ?? '';
                        
                        if (!empty($canva_link) && !filter_var($canva_link, FILTER_VALIDATE_URL)) {
                            $error = "Invalid Canva link format";
                        } else {
                            // Check if submission already exists
                            $existing_check = $link->prepare("SELECT id FROM finalist_submissions WHERE id_tim = ?");
                            $existing_check->bind_param("i", $team['id_tim']);
                            $existing_check->execute();
                            
                            if ($existing_check->get_result()->num_rows > 0) {
                                // Update existing submission
                                $stmt = $link->prepare("UPDATE finalist_submissions SET file_path = ?, canva_link = ?, updated_at = NOW() WHERE id_tim = ?");
                                $stmt->bind_param("ssi", $filename, $canva_link, $team['id_tim']);
                            } else {
                                // Insert new submission
                                $stmt = $link->prepare("INSERT INTO finalist_submissions (id_tim, file_path, canva_link, kategori, status) VALUES (?, ?, ?, ?, 'pending')");
                                $stmt->bind_param("isss", $team['id_tim'], $filename, $canva_link, $kategori);
                            }
                        }
                    } else {
                        // Regular semifinal submission
                        // Check if submission already exists
                        $existing_check = $link->prepare("SELECT id FROM semifinal_submission WHERE id_tim = ?");
                        $existing_check->bind_param("i", $team['id_tim']);
                        $existing_check->execute();
                        
                        if ($existing_check->get_result()->num_rows > 0) {
                            // Update existing submission
                            $stmt = $link->prepare("UPDATE semifinal_submission SET file_path = ?, submitted_at = NOW() WHERE id_tim = ?");
                            $stmt->bind_param("si", $filename, $team['id_tim']);
                        } else {
                            // Insert new submission
                            $stmt = $link->prepare("INSERT INTO semifinal_submission (id_tim, file_path, kategori, status) VALUES (?, ?, ?, 'pending')");
                            $stmt->bind_param("iss", $team['id_tim'], $filename, $kategori);
                        }
                    }
                    
                    if ($stmt->execute()) {
                        $success = true;
                        $success_message = $table_type === 'finalist' ? 
                            "Final pitch deck submission successful! Your file and Canva link have been uploaded." : 
                            "Semifinal submission successful! Your file has been uploaded.";
                    } else {
                        $error = "Error saving submission";
                    }
                } else {
                    $error = "Error uploading file";
                }
            }
        }
    }
}

// Fetch qualified teams for dropdown
$teams_query = $link->query("
    SELECT DISTINCT t.nama_tim, t.kategori 
    FROM tim_lolos t 
    INNER JOIN registrasi_ulang r ON t.id_tim = r.id_tim 
    ORDER BY t.kategori, t.nama_tim
");
$qualified_teams = [];
while ($team = $teams_query->fetch_assoc()) {
    $qualified_teams[$team['kategori']][] = $team['nama_tim'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semifinal Submission - Decarbonizing</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Bricolage+Grotesque:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
    <!-- Navbar -->
    <?php require_once 'includes/navbar.php'; ?>

    <!-- Submission Form Section -->
    <section class="registration-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="registration-form-container">
                        <h2 class="text-center mb-4">Semifinal Submission</h2>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($success) && $success): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo $success_message ?? "Submission successful! Your file has been uploaded and is pending review."; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                            <div class="mb-3">
                                <label for="kategori" class="form-label">
                                    <i class="fas fa-tag me-2"></i>Category <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="kategori" name="kategori" required onchange="updateTeamsList()">
                                    <option value="">Select Category</option>
                                    <option value="BCC">Business Case Competition (BCC)</option>
                                    <option value="Paper">Call for Paper Competition</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please select a category.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="nama_tim" class="form-label">
                                    <i class="fas fa-users me-2"></i>Team Name <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="nama_tim" name="nama_tim" required>
                                    <option value="">Select Team</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please select your team name.
                                </div>
                                <div class="form-text">Only teams that have completed re-registration are listed</div>
                            </div>

                            <div class="mb-3">
                                <label for="submission_file" class="form-label">
                                    <i class="fas fa-file-pdf me-2"></i>Submission File <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control" id="submission_file" name="submission_file" accept=".pdf" required>
                                <div class="invalid-feedback">
                                    Please select a PDF file to upload.
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Only PDF files are allowed. Maximum file size: 10MB
                                </div>
                            </div>

                            <div class="mb-3" id="canvaLinkSection" style="display: none;">
                                <label for="canva_link" class="form-label">
                                    <i class="fas fa-link me-2"></i>Canva Presentation Link <span class="text-danger">*</span>
                                </label>
                                <input type="url" class="form-control" id="canva_link" name="canva_link" placeholder="https://www.canva.com/design/...">
                                <div class="invalid-feedback">
                                    Please provide a valid Canva presentation link.
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Provide the shareable link to your Canva pitch deck presentation for final round
                                </div>
                            </div>

                            <div class="mb-4" id="similarityWarning" style="display: none;">
                                <div class="alert alert-warning border-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Important Similarity Index Requirement:</strong>
                                    <div class="mt-2">
                                        <p class="mb-2">Your submission must have a <strong>similarity index of less than 20%</strong>. Please ensure that:</p>
                                        <ul class="mb-2">
                                            <li>The similarity check report/screenshot is included as an appendix in your full paper</li>
                                            <li>The similarity index percentage is clearly visible in the report</li>
                                            <li>All citations and references are properly formatted to avoid false positives</li>
                                            <li>Original content and proper paraphrasing are used throughout your paper</li>
                                        </ul>
                                        <p class="mb-0 text-danger">
                                            <i class="fas fa-info-circle me-1"></i>
                                            <strong>Note:</strong> Submissions with similarity index ≥20% or without the similarity report appendix will be automatically rejected.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4" id="finalistInfo" style="display: none;">
                                <div class="alert alert-success">
                                    <i class="fas fa-trophy me-2"></i>
                                    <strong>Finalist Team Detected!</strong>
                                    <div class="mt-2">
                                        <p class="mb-2">Congratulations! Your team is qualified for the finals and has verified registration.</p>
                                        <ul class="mb-0">
                                            <li>Upload your final presentation PDF file</li>
                                            <li>Provide your Canva presentation link</li>
                                            <li>Both files will be used for final judging</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-upload me-2"></i>Submit File
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h4>Contact Us</h4>
                    <div class="contact-info">
                        <a href="mailto:info@decarbo.com"><i class="fas fa-envelope"></i> info@decarbo.com</a>
                        <p><i class="fas fa-phone"></i> +62 123 456 789</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="https://www.instagram.com/decarbonizing.indonesia/" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://twitter.com/decarbo" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://linkedin.com/company/decarbo" target="_blank"><i class="fab fa-linkedin"></i></a>
                        <a href="mailto:info@decarbo.com"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h4>Newsletter</h4>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Enter your email">
                            <button class="btn btn-primary" type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    const qualifiedTeams = <?php echo json_encode($qualified_teams); ?>;

    function updateTeamsList() {
        const kategori = document.getElementById('kategori').value;
        const teamSelect = document.getElementById('nama_tim');
        const similarityWarning = document.getElementById('similarityWarning');
        const canvaSection = document.getElementById('canvaLinkSection');
        
        teamSelect.innerHTML = '<option value="">Select Team</option>';
        
        // Show/hide sections based on category
        if (kategori === 'Paper') {
            similarityWarning.style.display = 'block';
        } else {
            similarityWarning.style.display = 'none';
        }
        
        if (kategori && qualifiedTeams[kategori]) {
            qualifiedTeams[kategori].forEach(team => {
                const option = document.createElement('option');
                option.value = team;
                option.textContent = team;
                teamSelect.appendChild(option);
            });
            
            // Check if team is finalist to show Canva link section
            teamSelect.addEventListener('change', function() {
                checkIfFinalist(this.value, kategori);
            });
        }
    }

    function checkIfFinalist(teamName, kategori) {
            // AJAX call to check if team is finalist AND verified
            fetch('check_finalist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `team_name=${encodeURIComponent(teamName)}&kategori=${kategori}`
            })
            .then(response => response.json())
            .then(data => {
                const canvaSection = document.getElementById('canvaLinkSection');
                const canvaInput = document.getElementById('canva_link');
                const submitBtn = document.querySelector('button[type="submit"]');
                const finalistInfo = document.getElementById('finalistInfo');
                
                if (data.is_finalist && data.is_verified) {
                    // Show finalist info
                    finalistInfo.style.display = 'block';
                    
                    // Team is finalist and verified - show Canva section
                    canvaSection.style.display = 'block';
                    canvaInput.required = true;
                    submitBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Submit Final Pitch Deck';
                } else if (data.is_finalist && !data.is_verified) {
                    // Hide finalist info
                    finalistInfo.style.display = 'none';
                    
                    // Team is finalist but not verified yet
                    canvaSection.style.display = 'none';
                    canvaInput.required = false;
                    
                    // Show warning message
                    const existingWarning = document.getElementById('verificationWarning');
                    if (existingWarning) existingWarning.remove();
                    
                    const warningHTML = `
                        <div class="alert alert-warning" id="verificationWarning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Final Registration Required:</strong> Your team is qualified for finals but needs to complete final registration verification first.
                            Registration Status: <span class="badge bg-${data.registration_status === 'pending' ? 'warning' : 'danger'}">${data.registration_status || 'Not Registered'}</span>
                        </div>
                    `;
                    
                    canvaSection.insertAdjacentHTML('beforebegin', warningHTML);
                    submitBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Submit Semifinal File';
                } else {
                    // Hide finalist info
                    finalistInfo.style.display = 'none';
                    
                    // Regular semifinal team
                    canvaSection.style.display = 'none';
                    canvaInput.required = false;
                    submitBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Submit File';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Fallback to regular submission
                document.getElementById('canvaLinkSection').style.display = 'none';
                document.getElementById('canva_link').required = false;
                document.getElementById('finalistInfo').style.display = 'none';
            });
        }

    function validateForm() {
        const fileInput = document.getElementById('submission_file');
        const maxSize = 10 * 1024 * 1024; // 10MB
        
        if (!fileInput.files[0]) {
            alert('Please select a file to upload');
            return false;
        }
        
        if (fileInput.files[0].size > maxSize) {
            alert('File size must not exceed 10MB');
            return false;
        }
        
        if (fileInput.files[0].type !== 'application/pdf') {
            alert('Only PDF files are allowed');
            return false;
        }
        
        // Show loading state
        const submitBtn = document.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Uploading...';
        submitBtn.disabled = true;
        
        // Re-enable button after 30 seconds as fallback
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 30000);
        
        return true;
    }

    // Form validation feedback
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByTagName('form');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
    </script>
</body>
</html>