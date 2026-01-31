<?php
session_start();
// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Case Registration - Decarbo</title>
    
    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/registration.css">
</head>
<body>
    <!-- Navbar -->
    <?php // Navbar sudah di-include ?>

    <!-- Registration Form Section -->
    <section class="registration-section">
        <div class="container">
            <h2 class="section-title">Team Registration Form</h2>
            <div class="form-container">
                <?php if (isset($_SESSION['register_error'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_SESSION['register_error']) ?>
                    </div>
                    <?php unset($_SESSION['register_error']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['register_success'])): ?>
                    <script>
                        window.addEventListener('DOMContentLoaded', () => {
                            const modal = new bootstrap.Modal(document.getElementById('successModal'));
                            modal.show();
                        });
                    </script>
                    <?php unset($_SESSION['register_success']); ?>
                <?php endif; ?>
                <form id="registrationForm" class="needs-validation" action="handlers/registerBCC.php" method="POST" enctype="multipart/form-data" novalidate>
                    <?php
                    if (isset($_SESSION['register_error'])) {
                        echo '<div class="alert alert-danger">' . $_SESSION['register_error'] . '</div>';
                        unset($_SESSION['register_error']);
                    }
                    if (isset($_SESSION['register_success'])) {
                        echo '<div class="alert alert-success">' . $_SESSION['register_success'] . '</div>';
                        unset($_SESSION['register_success']);
                    }
                    ?>    
                <!-- Team Information -->
                    <div class="form-section">
                        <h3>Team Information</h3>
                        <div class="mb-3">
                            <label for="teamName" class="form-label">Team Name*</label>
                            <input type="text" class="form-control" id="teamName" name="teamName" required>
                        </div>
                        <div class="mb-3">
                            <label for="institution" class="form-label">University/Institution*</label>
                            <input type="text" class="form-control" id="institution" name="institution" required>
                        </div>
                    </div>

                    <!-- Team Leader Information -->
                    <div class="form-section">
                        <h3>Team Leader Information</h3>
                        <div class="mb-3">
                            <label for="leaderName" class="form-label">Team Leader Name*</label>
                            <input type="text" class="form-control" id="leaderName" name="leaderName" required>
                        </div>
                        <div class="mb-3">
                            <label for="leaderEmail" class="form-label">Team Leader Email*</label>
                            <input type="email" class="form-control" id="leaderEmail" name="leaderEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="leaderMajor" class="form-label">Team Leader Major/Department*</label>
                            <input type="text" class="form-control" id="leaderMajor" name="leaderMajor" required>
                        </div>
                        <div class="mb-3">
                            <label for="leaderWhatsapp" class="form-label">Team Leader Active WhatsApp Number*</label>
                            <input type="tel" class="form-control" id="leaderWhatsapp" name="leaderWhatsapp" required>
                        </div>
                        <div class="mb-3">
                            <label for="member1Gender" class="form-label">Gender*</label>
                            <select class="form-select" id="member1Gender" name="leaderGender" required>
                                <option value="Other">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>

                    <!-- Team Members Information -->
                    <div class="form-section">
                        <h3>Team Members Information</h3>
                        <!-- Member 1 -->
                        <div class="member-section">
                            <h4>Member 1</h4>
                            <div class="mb-3">
                                <label for="member1Name" class="form-label">Name*</label>
                                <input type="text" class="form-control" id="member1Name" name="member1Name" required>
                            </div>
                            <div class="mb-3">
                                <label for="member1Major" class="form-label">Major/Department*</label>
                                <input type="text" class="form-control" id="member1Major" name="member1Major" required>
                            </div>
                            <div class="mb-3">
                                <label for="member1Gender" class="form-label">Gender*</label>
                                <select class="form-select" id="member1Gender" name="member1Gender" required>
                                    <option value="Other">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>

                        <!-- Member 2 -->
                        <div class="member-section">
                            <h4>Member 2</h4>
                            <div class="mb-3">
                                <label for="member2Name" class="form-label">Name*</label>
                                <input type="text" class="form-control" id="member2Name" name="member2Name" required>
                            </div>
                            <div class="mb-3">
                                <label for="member2Major" class="form-label">Major/Department*</label>
                                <input type="text" class="form-control" id="member2Major" name="member2Major" required>
                            </div>
                            <div class="mb-3">
                                <label for="member2Gender" class="form-label">Gender*</label>
                                <select class="form-select" id="member2Gender" name="member2Gender" required>
                                    <option value="Ither">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Required Documents -->
                    <div class="form-section">
                        <h3>Required Documents</h3>
                        <div class="document-requirements">
                            <p class="requirements-text">Document Submission Requirements:</p>
                            <ul>
                                <li>Student Identity Card (valid for all team members and put in 1 .pdf file with the format Team Name_Student Identity Card file)</li>
                                <li>Proof of Follow Decarbonizing Indonesia Instagram Official Account at @decarbonizing.indonesia and @sre.undip (valid for all team members and put in 1 .pdf file with the format Team Name_Follow Proof file)</li>
                                <li>Screenshot proof of Sharing the Decarbonizing Indonesia 2025 Call for Business Case Competition Poster to at Least 3 Groups (WhatsApp/Line/Telegram) (valid for all team members and put in 1 .pdf file with the format Team Name_Poster file)</li>
                                <li>Screenshot proof of Re-Post of Decarbonizing Indonesia BCC's Poster to IG Story (valid for all team members and put in 1 .pdf file with the format Team Name_Repost file)</li>
                                <li>Screenshot proof of Post Twibbon Decarbonizing Indonesia on IG Feeds and tag our instagram account @Decarbonizing Indonesia. Instagram is not private (valid for all team members and put in 1 .pdf file with the format Team Name_Twibbon file)</li>
                            </ul>
                        </div>

                        <!-- Document Upload Fields -->
                        <div class="document-uploads">
                            <div class="mb-3">
                                <label for="ktmFile" class="form-label">Student Identity Cards*</label>
                                <input type="file" class="form-control" id="ktmFile" name="KTMProof" accept=".pdf" required>
                                <div class="form-text">PDF file containing all team members' ID cards. Format: Team Name_Student Identity Card</div>
                            </div>

                            <div class="mb-3">
                                <label for="igProof" class="form-label">Instagram Following Proof*</label>
                                <input type="file" class="form-control" id="igProof" name="followProof" accept=".pdf" required>
                                <div class="form-text">PDF file containing all members' follow proof. Format: Team Name_Follow Proof</div>
                            </div>

                            <div class="mb-3">
                                <label for="posterProof" class="form-label">Poster Sharing Proof*</label>
                                <input type="file" class="form-control" id="posterProof" name="posterProof" accept=".pdf" required>
                                <div class="form-text">PDF file containing sharing proof to 3 groups. Format: Team Name_Poster</div>
                            </div>

                            <div class="mb-3">
                                <label for="repostProof" class="form-label">IG Story Repost Proof*</label>
                                <input type="file" class="form-control" id="repostProof" name="repostProof" accept=".pdf" required>
                                <div class="form-text">PDF file containing all members' story repost. Format: Team Name_Repost</div>
                            </div>

                            <div class="mb-3">
                                <label for="twibbonProof" class="form-label">Twibbon Upload Proof*</label>
                                <input type="file" class="form-control" id="twibbonProof" name="twibbonProof" accept=".pdf" required>
                                <div class="form-text">PDF file containing all members' twibbon posts. Format: Team Name_Twibbon</div>
                                <a href="https://bit.ly/twibboncaptionbcc25" target="_blank" class="document-link">Download Twibbon Template</a>
                            </div>

                            <!-- <div class="mb-3">
                                <label for="originalityLetter" class="form-label">Originality Letter*</label>
                                <input type="file" class="form-control" id="originalityLetter" name="originalityLetter" accept=".pdf" required>
                                <div class="form-text">PDF file containing originality letter. Format: Team Name_OriginalityLetter</div>
                                <a href="https://docs.google.com/document/d/1oA6zMWsEN5dnQOu78kAvPrFvoPOYNE_2iLZ-ggC5Fss/edit?usp=sharing" target="_blank" class="document-link">Download Originality Letter Template</a>
                            </div> -->
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="termsCheck" name="termsCheck" required>
                            <label class="form-check-label" for="termsCheck">
                                I confirm that all information and documents provided are true and accurate.
                            </label>
                        </div>
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <button type="submit" class="btn btn-primary">Submit Registration</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Registration Successful!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Thank you for registering for the Decarbonizing Indonesia 2025 Business Case Competition!</p>
                    <p>We appreciate your enthusiasm and commitment to contribute to sustainable energy transition.</p>
                    <p>Upon successful registration, a confirmation email containing the official WhatsApp group invitation link will be sent to the team leader's email address.</p>
                    <p>All participants are required to join this WhatsApp group for important updates and announcements.</p>
                    <hr>
                    <p>If you have any questions, feel free to contact us via our official Instagram @decarbonizing.indonesia or contact our Contact Person below:</p>
                    <ul class="list-unstyled">
                        <li>Kei: <a href="https://wa.me/6281214006401">+62 812-1400-6401</a></li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                        form.classList.add('was-validated')
                    }
                }, false)
            })
        })()
    </script>
</body>
</html>