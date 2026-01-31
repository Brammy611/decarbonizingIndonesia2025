<?php
require_once 'includes/navbar.php';

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paper Registration - Decarbo</title>
    
    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/registration.css">
</head>
<body>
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
                <form id="registrationForm" class="needs-validation" novalidate action="handlers/registerPaper.php" method="POST" enctype="multipart/form-data">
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
                            <input type="text" class="form-control" id="teamName" name="namaTeam" required>
                        </div>
                        <div class="mb-3">
                            <label for="institution" class="form-label">University/Institution*</label>
                            <input type="text" class="form-control" id="institution" name="namaUniv" required>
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
                            <input type="tel" class="form-control" id="leaderWhatsapp" name="leaderWA" required>
                        </div>
                        <div class="mb-3">
                            <label for="member2Gender" class="form-label">Gender</label>
                            <select class="form-select" id="member2Gender" name="leaderGender">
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
                                <input type="text" class="form-control" id="member1Name" name="oneName" required>
                            </div>
                            <div class="mb-3">
                                <label for="member1Major" class="form-label">Major/Department*</label>
                                <input type="text" class="form-control" id="member1Major" name="oneMajor" required>
                            </div>
                            <div class="mb-3">
                                <label for="member1Gender" class="form-label">Gender*</label>
                                <select class="form-select" id="member1Gender" name="oneGender" required>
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
                                <label for="member2Name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="member2Name" name="twoName" placeholder="If none, enter '-'">
                            </div>
                            <div class="mb-3">
                                <label for="member2Major" class="form-label">Major/Department</label>
                                <input type="text" class="form-control" id="member2Major" name="twoMajor" placeholder="If none, enter '-'">
                            </div>
                            <div class="mb-3">
                                <label for="member2Gender" class="form-label">Gender</label>
                                <select class="form-select" id="member2Gender" name="twoGender">
                                    <option value="Other">Select Gender</option>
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
                                <li>Each team must attach scanned Student ID Cards (KTM) of all team members.</li>
                                <li>All participants must follow Instagram accounts @decarbonizing.indonesia and @sre.undip.</li>
                                <li>Each team must share the Call for Paper Poster to at least 3 social media groups.</li>
                                <li>All participants must upload the twibbon and tag @decarbonizing.indonesia.</li>
                            </ul>
                        </div>

                        <!-- Document Upload Fields -->
                        <div class="document-uploads">
                            

                            <div class="mb-3">
                                <label for="ktmFile" class="form-label">Student ID Cards (KTM)*</label>
                                <input type="file" class="form-control" id="ktmFile" accept=".pdf" name="KTMProof" required>
                                <div class="form-text">Combined PDF file (max. 10 MB). Format: KTM_TEAM NAME</div>
                            </div>

                            <div class="mb-3">
                                <label for="igProof" class="form-label">Instagram Following Proof*</label>
                                <input type="file" class="form-control" id="igProof" accept=".pdf" name="followProof" required>
                                <div class="form-text">PDF file (max. 10 MB). Format: FOLLOWING PROOF_TEAM NAME</div>
                            </div>

                            <div class="mb-3">
                                <label for="posterProof" class="form-label">Poster Sharing Proof*</label>
                                <input type="file" class="form-control" id="posterProof" accept=".pdf" name="posterProof" required>
                                <div class="form-text">PDF file (max. 10 MB). Format: POSTER_TEAM NAME</div>
                            </div>

                            <div class="mb-3">
                                <label for="twibbonProof" class="form-label">Twibbon Upload Proof*</label>
                                <input type="file" class="form-control" id="twibbonProof" accept=".pdf" name="twibbonProof" required>
                                <div class="form-text">PDF file (max. 10 MB). Format: TWIBBON_TEAM NAME</div>
                                <a href="https://bit.ly/twibboncaptioncfp25" target="_blank" class="document-link">Download Twibbon Template</a>
                            </div>

                            <div class="mb-3">
                                <label for="originalityLetter" class="form-label">Statement of Originality*</label>
                                <input type="file" class="form-control" id="originalityLetter" accept=".pdf" name="originalityLetter" required>
                                <div class="form-text">PDF file (max. 10 MB). Format: ORIGINALITY_TEAM NAME</div>
                                <a href="https://bit.ly/suratorisinalitaskaryacfp2025" target="_blank" class="document-link">Download Template</a>
                            </div>

                            <div class="mb-3">
                                <label for="commitmentLetter" class="form-label">Commitment Letter*</label>
                                <input type="file" class="form-control" id="commitmentLetter" accept=".pdf" name="commitmentLetter" required>
                                <div class="form-text">PDF file (max. 10 MB). Format: COMMITMENT_TEAM NAME</div>
                                <a href="https://bit.ly/suratkomitmencfp2025" target="_blank" class="document-link">Download Template</a>
                            </div>

                            <div class="mb-3">
                                <label for="endorsementLetter" class="form-label">Letter of Endorsement*</label>
                                <input type="file" class="form-control" id="endorsementLetter" accept=".pdf" name="endorsementLetter" required>
                                <div class="form-text">PDF file (max. 10 MB). Format: ENDORSEMENT_TEAM NAME</div>
                                <a href="https://bit.ly/suratrekomendasidosencfp2025" target="_blank" class="document-link">Download Template</a>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="form-section">
                        <h3>Abstract Submission</h3>
                        <div class="document-uploads">
                            <div class="mb-3">
                                <label for="abstractPaper" class="form-label">Abstract Paper Submission*</label>
                                <input type="file" class="form-control" id="abstractPaper" accept=".pdf" name="abstractPaper" required>
                                <div class="form-text">PDF file (max. 10 MB). Format: ABSTRACT_TEAM NAME</div>
                            </div>
                    </div> -->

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

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <!-- ... footer content ... -->
    </footer>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Registration Successful!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Thank you for registering for the Decarbonizing Indonesia 2025 Call for Paper!</p>
                    <p>We appreciate your enthusiasm and commitment to contribute to sustainable energy transition.</p>
                    <p>Upon successful registration, a confirmation email containing the official Telegram group invitation link will be sent to the team leader's email address.</p>
                    <p>All participants are required to join this Telegram group for important updates and announcements.</p>
                    <hr>
                    <p>If you have any questions, feel free to contact us via our official Instagram @decarbonizing.indonesia or contact our Contact Person below:</p>
                    <ul class="list-unstyled">
                        <li>Kaila: <a href="tel:+6281289659243">+62 812-8965-9243</a></li>
                        <li>Nafia: <a href="tel:+6285608154515">+62 856-0815-4515</a></li>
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
        // Form validation and submission
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        // Jika form tidak valid, hentikan submit dan beri class validasi
                        event.preventDefault()
                        event.stopPropagation()
                        form.classList.add('was-validated')
                    } 
                    // Jika form valid, biarkan form dikirim ke registerPaper.php (default action)
                }, false)
            })
        })()
    </script>
</body>
</html>