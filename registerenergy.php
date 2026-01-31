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
    <?php // Navbar sudah di-include di atas ?>


    <!-- Registration Form Section -->
    <section class="registration-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="registration-form-container">
                        <h2 class="text-center mb-4">Event Registration</h2>
                        <form id="registrationForm" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="teamName" class="form-label">Nama Universitas</label>
                                <input type="text" class="form-control" id="teamName" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan nama kampus kamu.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Jurusan</label>
                                <input type="text" class="form-control" id="leaderName" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan jurusan kamu.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Nama </label>
                                <input type="text" class="form-control" id="leaderName" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan nama kamu.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Jenis Kelamin</label>
                                <input type="text" class="form-control" id="leaderName" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan jenis kelamin.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Nomor Handphone</label>
                                <input type="text" class="form-control" id="leaderName" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan nomor handphone.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan email yang valid.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="leaderName" class="form-label">Student ID</label>
                                <input type="text" class="form-control" id="leaderName" required>
                                <div class="invalid-feedback">
                                    Mohon masukkan student id.
                                </div>
                            </div>                      
                            <div class="mb-3">
                                <label for="eventSelect" class="form-label">Select Event</label>
                                <select class="form-select" id="eventSelect" required>
                                    <option value="">Pilih Kompetisi...</option>
                                    <option value="competition">Energy Day</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please select an event.
                                </div>
                            </div> 

                            <div class="mb-3">
                                <label for="formFile" class="form-label">Bukti Follow</label>
                                <input class="form-control" type="file" id="formFile" accept=".pdf,.doc,.docx">
                                <div class="form-text">Mohon unggah bukti follow (PDF, DOC, or DOCX format)</div>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="termsCheck" required>
                                <label class="form-check-label" for="termsCheck">I agree to the terms and conditions</label>
                                <div class="invalid-feedback">
                                    You must agree before submitting.
                                </div>
                            </div>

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