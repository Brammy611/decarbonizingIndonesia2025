<?php require_once 'includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decarbo - Environmental Competition</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Great+Vibes&family=Kavoon&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&family=Playwrite+AU+SA:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Sacramento&family=Sniglet:wght@400;800&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/styleHome.css">
</head>
<body>
    <!-- Navbar -->
    <?php // Navbar sudah di-include di atas ?>

    <!-- Carousel -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/decarbo(1).png" class="d-block w-100" alt="Environmental Event">
                <div class="carousel-caption">
                    <h1>Welcome to Decarbonizing 2025</h1>
                    <p>Join us in creating a sustainable future</p>
                    <a href="#events" class="btn btn-primary">Learn More</a>
                </div>
            </div>
            <div class="carousel-item active">
                <img src="images/decarbo.png" class="d-block w-100" alt="Environmental Event">
                <div class="carousel-caption">
                    <h1>Energy Day</h1>
                    <p>Join us in creating a sustainable future</p>
                    <a href="#events" class="btn btn-primary">Learn More</a>
                </div>
            </div>
            <div class="carousel-item active">
                <img src="images/decarbo.png" class="d-block w-100" alt="Environmental Event">
                <div class="carousel-caption">
                    <h1>Competition</h1>
                    <p>Join us in creating a sustainable future</p>
                    <a href="#events" class="btn btn-primary">Learn More</a>
                </div>
            </div>
            <div class="carousel-item active">
                <img src="images/decarbo.png" class="d-block w-100" alt="Environmental Event">
                <div class="carousel-caption">
                    <h1>Social Project</h1>
                    <p>Join us in creating a sustainable future</p>
                    <a href="#events" class="btn btn-primary">Learn More</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- About us -->
    <section id="aboutus">
        <div class="container mt-3 story pt-4">
        <h2 id="ourStory"><strong>DECARBONIZING</strong></h2>
        <img src="images/decarbo_logo_png.png" alt="">
        <p>
            Decarbonizing Indonesia is an annual event organized by the Society of Renewable Energy at Diponegoro University. This year, we carry the main theme 
            <strong class="tema">"Energizing The Future: Accelerating Sustainable Transition"</strong>. 
            The purpose of this event is to provide knowledge, foster a mindset, and offer a platform for individuals to develop ideas and contribute to addressing and preventing climate change issues.
        </p>
        </div>
    </section>

    <!-- Prize Section -->
    <section id="prize" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Total Prize Pool</h2>
            <div class="prize-amount">
                Rp <span id="prizeCounter">0</span>
            </div>
        </div>
    </section>

    <!-- Case Collaborator Sections -->
    <section class="collaborator-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">Case Collaborators</h2>
            
            <!-- Prelim & Semifinal -->
            <h3 class="section-subtitle text-center mb-4">Preliminary & Semifinal Round</h3>
            <div class="collaborator-card mb-5">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="collaborator-image">
                            <img src="images/collaborator-prelim.jpg" alt="Prelim Collaborator" class="img-fluid rounded">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="collaborator-info">
                            <h3>Dr. John Doe</h3>
                            <p class="position">Head of Environmental Research</p>
                            <p class="institution">University of Example</p>
                            <div class="social-links">
                                <a href="#" class="me-3"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fas fa-globe"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Final -->
            <h3 class="section-subtitle text-center mb-4">Final Round</h3>
            <div class="collaborator-card">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="collaborator-image">
                            <img src="images/collaborator-final.jpg" alt="Final Collaborator" class="img-fluid rounded">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="collaborator-info">
                            <h3>Prof. Jane Smith</h3>
                            <p class="position">Director of Sustainability</p>
                            <p class="institution">Global Environmental Institute</p>
                            <div class="social-links">
                                <a href="#" class="me-3"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fas fa-globe"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Events</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="card event-card">
                        <img src="images/decarbo.png" class="card-img-top" alt="Energy Day">
                        <div class="card-body">
                            <h3>Energy Day</h3>
                            <p>Join our flagship event focused on renewable energy solutions.</p>
                            <a href="registration.php" class="btn btn-primary">Register Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card event-card">
                        <img src="images/decarbo(1).png" class="card-img-top" alt="Competition">
                        <div class="card-body">
                            <h3>Competition</h3>
                            <p>Showcase your innovative ideas for a greener future.</p>
                            <a href="competition.php" class="btn btn-primary">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call for Sponsor Section -->
    <section class="sponsor-section py-5" id="sponsor">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="section-title">Call for <span class="highlight">Sponsor</span></h2>
                    <p class="section-subtitle">Be part of Indonesia's sustainable energy transition movement</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="sponsor-content text-center">
                        <p class="mb-4">Join us in shaping Indonesia's sustainable future through Decarbonizing Indonesia 2025. As a sponsor, you'll have the opportunity to showcase your commitment to environmental sustainability while connecting with innovative young minds across the nation.</p>
                        <div class="sponsor-benefits">
                            <h3>Sponsorship Benefits</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="benefit-item">
                                        <i class="fas fa-bullhorn"></i>
                                        <h4>Brand Exposure</h4>
                                        <p>Reach thousands of students and professionals across Indonesia</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="benefit-item">
                                        <i class="fas fa-handshake"></i>
                                        <h4>Network Access</h4>
                                        <p>Connect with potential talents and industry leaders</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="benefit-item">
                                        <i class="fas fa-leaf"></i>
                                        <h4>ESG Impact</h4>
                                        <p>Demonstrate your commitment to sustainability</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="benefit-item">
                                        <i class="fas fa-users"></i>
                                        <h4>Community Engagement</h4>
                                        <p>Engage with Indonesia's future leaders</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sponsor-cta mt-5">
                            <a href="https://wa.me/62895413032173" class="btn btn-primary">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4" id="footer">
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
                
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS and Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-kit-code.js"></script>
    <script>
        // Counter Animation
        const counterAnimation = () => {
            const target = 7000000;
            const duration = 2000; // 2 seconds
            const step = Math.ceil(target / (duration / 16)); // 60fps
            let current = 0;
            const counter = document.getElementById('prizeCounter');

            const updateCounter = () => {
                current += step;
                if (current > target) {
                    current = target;
                }
                counter.textContent = current.toLocaleString('id-ID');
                if (current < target) {
                    requestAnimationFrame(updateCounter);
                }
            };

            updateCounter();
        };

        // Start animation when element is in viewport
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    counterAnimation();
                    observer.disconnect();
                }
            });
        });

        observer.observe(document.querySelector('.prize-amount'));
    </script>
</body>
</html>