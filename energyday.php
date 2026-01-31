<?php require_once 'includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Energy Day - Decarbo</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Great+Vibes&family=Kavoon&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&family=Playwrite+AU+SA:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Sacramento&family=Sniglet:wght@400;800&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/energyday.css">
</head>
<body>
    <!-- Navbar (same as home.html) -->
    <?php // Navbar sudah di-include di atas ?>


    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <h1 class="display-4" id="judul">Energy Day</h1>
                    <p class="lead">Join us for a day of innovation and sustainable energy solutions</p>
                    <div class="event-details">
                        <p><i class="fas fa-calendar"></i> September 27, 2025</p>
                        <p><i class="fas fa-location-dot"></i> Universitas Diponegoro, Semarang</p>
                        <p><i class="fas fa-clock"></i> 11:00 AM - 05:00 PM</p>
                    </div>
                    <a href="registerenergy.html" class="btn btn-primary btn-lg mt-4">Register Now</a>
                </div>
                <div class="col-lg-6">
                    <img src="images/decarbo.png" alt="Energy Day Event" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Event Schedule -->
    <section class="schedule-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">Event Schedule</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="time">11:00 AM</div>
                    <div class="content">
                        <h4>Open Gate</h4>
                        <p>Participant Registration for Energy Day</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="time">1:00 PM</div>
                    <div class="content">
                        <h4>Opening Ceremony</h4>
                        <p>Welcome Speech and Opening of the Energy Day Event</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="time">2:00 PM</div>
                    <div class="content">
                        <h4>Keynote Speaker</h4>
                        <p>Presentation by the Guest Speaker</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="time">3:00 PM</div>
                    <div class="content">
                        <h4>Awarding Competition</h4>
                        <p>Announcement of Winners and Prize Distribution</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="time">4:00 PM</div>
                    <div class="content">
                        <h4>Closing</h4>
                        <p>Closing of the Event</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Speakers Section -->
    <section class="speakers-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Speakers</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="speaker-card">
                        <div class="speaker-image">
                            <img src="images/decarbo(8).png" alt="Speaker 1" class="img-fluid">
                        </div>
                        <div class="speaker-info">
                            <h3>Dr. Sarah Johnson</h3>
                            <p class="position">Renewable Energy Expert</p>
                            <p class="organization">Green Energy Institute</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="speaker-card">
                        <div class="speaker-image">
                            <img src="images/decarbo(8).png" alt="Speaker 2" class="img-fluid">
                        </div>
                        <div class="speaker-info">
                            <h3>Prof. David Chen</h3>
                            <p class="position">Sustainability Researcher</p>
                            <p class="organization">Environmental Research Center</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="speaker-card">
                        <div class="speaker-image">
                            <img src="images/decarbo(8).png" alt="Speaker 3" class="img-fluid">
                        </div>
                        <div class="speaker-info">
                            <h3>Dr. Maria Rodriguez</h3>
                            <p class="position">Climate Change Specialist</p>
                            <p class="organization">Global Climate Initiative</p>
                        </div>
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

    <!-- Bootstrap JS and Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-kit-code.js"></script>
</body>
</html>