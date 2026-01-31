<?php require_once 'includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competitions - Decarbo</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Bricolage+Grotesque:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/competition.css">
</head>
<body>
<?php // Navbar sudah di-include di atas ?>


    <!-- Competition Header -->
    <section class="competition-header">
        <div class="container">
            <h1 class="text-center">Decarbonizing Competitions</h1>
            <p class="text-center lead">Choose your path to innovation and sustainability</p>
        </div>
    </section>

    <!-- Competition Cards -->
    <section class="competition-section">
        <div class="container" id="">
            <div class="row justify-content-center">
                <!-- Business Case Competition Card -->
                <div class="col-md-6">
                    <div class="competition-card" onclick="toggleCard(this)">
                        <div class="card-header">
                            <h2>Business Case Competition</h2>
                            <span class="toggle-icon">+</span>
                        </div>
                        <div class="card-content">
                            <div class="description">
                                <h3>About the Competition</h3>
                                <p>The Decarbonizing Indonesia 2025 Business Case Competition invites students from across Indonesia to tackle real-world business challenges related to the transition toward cleaner and more sustainable energy systems. Carrying the theme "Energizing the Future: Accelerating Sustainable Transition", this competition aims to sharpen participants's critical thinking, strategic analysis, and creativity in developing policy-based and business innovation solutions. Spanning three stages (preliminary, semifinal, and final), contestants will produce infographics, comprehensive reports, and persuasive pitching presentations before a panel of judges.</p>
                            </div>

                            <div class="requirements">
                                <h3>General Requirements</h3>
                                <ul>
                                    <li>Team of 2-3 undergraduate students</li>
                                    <li>Valid student ID required</li>
                                    <li>Cross-university teams not allowed</li>
                                    <li>Post twibbon</li>
                                </ul>
                            </div>

                            <!-- Add Case Collaborator Section -->
                            <div class="case-collaborator">
                                <h3>Case Collaborator</h3>
                                <div class="collaborator-card">
                                    <div class="collaborator-logo">
                                        <img src="images/logoiesr.png" alt="Pertamina Logo" class="img-fluid">
                                    </div>
                                    <div class="collaborator-info">
                                        <h4>Institute for Essential Services Reform</h4>
                                        <p>Independent think tank on energy and sustainability in Indonesia</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Timeline continues... -->
                            <div class="timeline">
                                
                                    <h3>Competition Timeline</h3>
                                    
                                    <!-- Registration Phase -->
                                    <div class="timeline-phase">
                                        <h4 class="phase-title">Registration Period</h4>
                                        <div class="timeline-item">
                                            <div class="time">June 14, 2025</div>
                                            <div class="content">
                                                <h4>Open Early Bird</h4>
                                                <p>Early registration period begins.</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="time">June 22, 2025</div>
                                            <div class="content">
                                                <h4>Open Registration Phase 1</h4>
                                                <p>First registration period for participants.</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="time">July 7, 2025</div>
                                            <div class="content">
                                                <h4>Open Registration Phase 2</h4>
                                                <p>Second registration period for participants.</p>
                                            </div>
                                        </div>
                                    </div>
                                
                                    <!-- Preliminary Round -->
                                    <div class="timeline-phase">
                                        <h4 class="phase-title">Preliminary Round</h4>
                                        <div class="timeline-item">
                                            <div class="time">July 16, 2025</div>
                                            <div class="content">
                                                <h4>Technical Meeting</h4>
                                                <p>Preliminary stage technical briefing via Zoom.</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="time">July 28, 2025</div>
                                            <div class="content">
                                                <h4>Deadline Infographic Submission</h4>
                                                <p>Submit your infographic for the preliminary round.</p>
                                            </div>
                                        </div>
                                    </div>
                                
                                    <!-- Semifinal Round -->
                                    <div class="timeline-phase">
                                        <h4 class="phase-title">Semifinal Round</h4>
                                        <div class="timeline-item">
                                            <div class="time">August 5, 2025</div>
                                            <div class="content">
                                                <h4>Semifinalists Announcement</h4>
                                                <p>Announcement of teams advancing to the semifinal.</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="time">August 6, 2025</div>
                                            <div class="content">
                                                <h4>Semifinal Re-registration</h4>
                                                <p>Re-register to confirm participation in semifinal round.</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="time">August 13, 2025</div>
                                            <div class="content">
                                                <h4>Workshop</h4>
                                                <p>Online workshop session to support semifinal preparation.</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="time">August 25, 2025</div>
                                            <div class="content">
                                                <h4>Deadline Full Report Submission</h4>
                                                <p>Submit your full case analysis report for semifinal round.</p>
                                            </div>
                                        </div>
                                    </div>
                                
                                    <!-- Final Round -->
                                    <div class="timeline-phase">
                                        <h4 class="phase-title">Final Round</h4>
                                        <div class="timeline-item">
                                            <div class="time">September 3, 2025</div>
                                            <div class="content">
                                                <h4>Finalists Announcement</h4>
                                                <p>Announcement of teams advancing to the final round.</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="time">September 5, 2025</div>
                                            <div class="content">
                                                <h4>Final Technical Meeting</h4>
                                                <p>Final round briefing for pitching session.</p>
                                            </div>
                                        </div>
                                        <div class="timeline-item">
                                            <div class="time">September 27, 2025</div>
                                            <div class="content">
                                                <h4>Final Presentation</h4>
                                                <p>Present your solution to judges at Diponegoro University.</p>
                                            </div>
                                        </div>
                                    </div>
                                
                            </div>
                            

                            <div class="action-buttons">
                                <a href="docs/business-case-guidebook.pdf" class="btn btn-outline-primary" target="_blank">Download Guidebook</a>
                                <a href="register.php?competition=business-case" class="btn btn-primary">Register Now</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Call for Paper Card -->
                <div class="col-md-6">
                    <div class="competition-card" onclick="toggleCard(this)">
                        <div class="card-header">
                            <h2>Call for Paper</h2>
                            <span class="toggle-icon">+</span>
                        </div>
                        <div class="card-content">
                            <div class="description">
                                <h3>About the Competition</h3>
                                <p>The Call for Paper program under the Decarbonizing Indonesia 2025 initiative serves as an academic platform for university students to contribute scientifically to Indonesia’s sustainable energy transition. Through the submission of research-based papers, participants are encouraged to explore strategic issues such as renewable energy, energy efficiency, decarbonization policies, and sustainable resource management. This competition aims to foster a culture of critical and scientific thinking while empowering youth to take part in achieving Indonesia’s net-zero emission goals. Selected papers will be published and may serve as valuable insights for future policymaking.</p>
                            </div>

                            <div class="requirements">
                                <h3>General Requirements</h3>
                                <ul>
                                    <li>Individual or team submission (max 3 people)</li>
                                    <li>Open for undergraduate and graduate students</li>
                                    <li>Original research required</li>
                                    <li>Post twibbon</li>
                                </ul>
                            </div>

                            <!-- Timeline continues... -->
                            <div class="timeline">
                                
                                <h3>Competition Timeline</h3>
                                
                                <!-- Registration Phase -->
                                <div class="timeline-phase">
                                    <h4 class="phase-title">Registration Period</h4>
                                    <div class="timeline-item">
                                        <div class="time">June 14, 2025</div>
                                        <div class="content">
                                            <h4>Open Early Bird</h4>
                                            <p>Early registration period begins.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="time">June 22, 2025</div>
                                        <div class="content">
                                            <h4>Open Registration Phase 1</h4>
                                            <p>First registration period for participants.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="time">July 7, 2025</div>
                                        <div class="content">
                                            <h4>Open Registration Phase 2</h4>
                                            <p>Second registration period for participants.</p>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Preliminary Round -->
                                <div class="timeline-phase">
                                    <h4 class="phase-title">Preliminary Round</h4>
                                    <div class="timeline-item">
                                        <div class="time">July 16, 2025</div>
                                        <div class="content">
                                            <h4>Technical Meeting</h4>
                                            <p>Preliminary stage technical briefing via Zoom.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="time">July 28, 2025</div>
                                        <div class="content">
                                            <h4>Deadline Abstract Submission</h4>
                                            <p>Submit your infographic for the preliminary round.</p>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Semifinal Round -->
                                <div class="timeline-phase">
                                    <h4 class="phase-title">Semifinal Round</h4>
                                    <div class="timeline-item">
                                        <div class="time">August 5, 2025</div>
                                        <div class="content">
                                            <h4>Semifinalists Announcement</h4>
                                            <p>Announcement of teams advancing to the semifinal.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="time">August 6, 2025</div>
                                        <div class="content">
                                            <h4>Semifinal Re-registration</h4>
                                            <p>Re-register to confirm participation in semifinal round.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="time">August 13, 2025</div>
                                        <div class="content">
                                            <h4>Workshop</h4>
                                            <p>Online workshop session to support semifinal preparation.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="time">August 25, 2025</div>
                                        <div class="content">
                                            <h4>Deadline Full Paper Submission</h4>
                                            <p>Submit your full paper for semifinal round.</p>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Final Round -->
                                <div class="timeline-phase">
                                    <h4 class="phase-title">Final Round</h4>
                                    <div class="timeline-item">
                                        <div class="time">September 3, 2025</div>
                                        <div class="content">
                                            <h4>Finalists Announcement</h4>
                                            <p>Announcement of teams advancing to the final round.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="time">September 5, 2025</div>
                                        <div class="content">
                                            <h4>Final Technical Meeting</h4>
                                            <p>Final round briefing for pitching session.</p>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="time">September 27, 2025</div>
                                        <div class="content">
                                            <h4>Final Presentation</h4>
                                            <p>Present your solution to judges at Diponegoro University.</p>
                                        </div>
                                    </div>
                                </div>
                            
                        </div>

                            <div class="action-buttons">
                                <a href="docs/call-for-paper-guidelines.pdf" class="btn btn-outline-primary" target="_blank">Download Guidelines</a>
                                <a href="register.php?competition=call-for-paper" class="btn btn-primary">Register Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Add before closing body tag -->
    <script>
        function toggleCard(card) {
            card.classList.toggle('expanded');
            const icon = card.querySelector('.toggle-icon');
            icon.textContent = card.classList.contains('expanded') ? '−' : '+';
        }
    </script>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>