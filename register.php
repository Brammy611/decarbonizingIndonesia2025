<?php require_once 'includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Decarbo Events</title>
    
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
    <?php // Navbar sudah di-include ?>

    <!-- Registration Form Section -->
    <section class="registration-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="registration-form-container">
                        <h2 class="text-center mb-4">Event Registration</h2>
                        <form action="handlers/register_event.php" method="post" enctype="multipart/form-data">                            <?php
                            if (isset($_SESSION['register_success'])) {
                                echo '<div class="alert alert-success">' . $_SESSION['register_success'] . '</div>';
                                unset($_SESSION['register_success']);
                            }
                            if (isset($_SESSION['register_error'])) {
                                echo '<div class="alert alert-danger">' . $_SESSION['register_error'] . '</div>';
                                unset($_SESSION['register_error']);
                            }
                            ?>
                            <div class="mb-3">
                                <label for="teamName" class="form-label">Nama Tim</label>
                                <input type="text" class="form-control" id="team_name" name="team_name" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan nama tim kamu.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="teamName" class="form-label">Nama Universitas</label>
                                <input type="text" class="form-control" id="university" name="university_name" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan nama kampus kamu.
                                </div>
                                
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Jurusan Ketua</label>
                                <input type="text" class="form-control" id="leader_major" name="leader_major" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan jurusan ketua.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Nama Ketua Tim</label>
                                <input type="text" class="form-control" id="leader_name" name="leader_name" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan nama ketua tim.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Jenis Kelamin</label>
                                <input type="text" class="form-control" id="leader_gender" name="leader_gender" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan jenis kelamin ketua.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Nomor Handphone Ketua</label>
                                <input type="text" class="form-control" id="leader_phone" name="leader_phone" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan nomor handphone ketua.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Ketua</label>
                                <input type="email" class="form-control" id="leader_email" name="leader_email" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan email ketua yang valid.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Student ID Ketua</label>
                                <input type="text" class="form-control" id="leader_id" name="leader_student_id" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan student id ketua.
                                </div>
                            </div>                      

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Nama Anggota 1</label>
                                <input type="text" class="form-control" id="member1_name" name="member1_name" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan nama anggota 1.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Jenis Kelamin</label>
                                <input type="text" class="form-control" id="member1_gender" name="member1_gender" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan jenis kelamin anggota 1.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Student ID Anggota 1</label>
                                <input type="text" class="form-control" id="member1_student_id" name="member1_student_id" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan student id anggota 1.
                                </div>
                            </div> 

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Nama Anggota 2</label>
                                <input type="text" class="form-control" id="member2_name" name="member2_name" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan nama anggota 2.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Jenis Kelamin</label>
                                <input type="text" class="form-control" id="member2_gender" name="member2_gender" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan jenis kelamin anggota 2.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Student ID Anggota 2</label>
                                <input type="text" class="form-control" id="member2_student_id" name="member2_student_id" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan student id anggota 2.
                                </div>
                            </div> 

                            <div class="mb-3">
                                <label for="eventSelect" class="form-label">Select Event</label>
                                <select class="form-select" id="event_type" name="event_type" required>
                                    <option value="">Pilih Kompetisi...</option>
                                    <option value="Business Case Competition">Business Case Competition</option>
                                    <option value="Call for Paper Competition">Call for Paper Competition</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please select an event.
                                </div>
                            </div> 

                            <div class="mb-3">
                                <label for="followProof" class="form-label">Link Google Drive Bukti Follow</label>
                                <input type="url" class="form-control" id="followProof" name="follow_proof" 
                                    placeholder="https://drive.google.com/..." required>
                                <div class="invalid-feedback">
                                    Mohon masukkan link Google Drive yang valid.
                                </div>
                                <div class="form-text">Mohon masukkan link Google Drive untuk bukti follow Instagram</div>
                            </div>

                            <div class="mb-3">
                                <label for="twibbonProof" class="form-label">Link Google Drive Bukti Upload Twibbon</label>
                                <input type="url" class="form-control" id="twibbonProof" name="twibbon_proof" 
                                    placeholder="https://drive.google.com/..." required>
                                <div class="invalid-feedback">
                                    Mohon masukkan link Google Drive yang valid.
                                </div>
                                <div class="form-text">Mohon masukkan link Google Drive untuk bukti upload twibbon</div>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="termsCheck" name="agreed_terms" required>
                                <label class="form-check-label" for="termsCheck">I agree to the terms and conditions</label>
                                <div class="invalid-feedback">
                                    You must agree before submitting.
                                </div>
                            </div>

                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <button type="submit" class="btn btn-primary w-100">Submit Registration</button>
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
                        <a href="email:"><i class="fas fa-envelope"></i></a>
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
    <!-- Custom JS -->
    <script src="js/register.js"></script>
    <script src="js/script.js"></script>
</body>
</html>