<?php
require_once '../config/database.php';

// Fetch latest journals
$latest_journals = $link->query("SELECT * FROM jurnal WHERE status = 'active' ORDER BY published_date DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scientific Journal Publisher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1>Welcome to Scientific Journal Publisher</h1>
                    <p class="lead">Publishing high-quality research papers across various scientific disciplines</p>
                    <a href="submit-article.php" class="btn btn-light btn-lg">Submit Your Article</a>
                </div>
                <div class="col-md-6">
                    <img src="images/hero-image.png" alt="Journal Publishing" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Journals -->
    <section class="latest-journals py-5">
        <div class="container">
            <h2 class="text-center mb-4">Latest Journals</h2>
            <div class="row">
                <?php while($journal = $latest_journals->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="uploads/covers/<?php echo $journal['cover_image']; ?>" 
                             class="card-img-top" alt="<?php echo $journal['judul']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $journal['judul']; ?></h5>
                            <p class="card-text"><?php echo substr($journal['deskripsi'], 0, 100); ?>...</p>
                            <p class="text-muted">ISSN: <?php echo $journal['issn']; ?></p>
                            <a href="journal-detail.php?id=<?php echo $journal['id']; ?>" 
                               class="btn btn-primary">Read More</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center mt-4">
                <a href="journals.php" class="btn btn-outline-primary">View All Journals</a>
            </div>
        </div>
    </section>

    <!-- Publisher Info -->
    <section class="publisher-info py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2>About Our Publisher</h2>
                    <p>We are dedicated to publishing cutting-edge research across various scientific disciplines. 
                       Our commitment to quality and academic integrity ensures that researchers can trust our platform 
                       for their scholarly publications.</p>
                    <a href="about.php" class="btn btn-primary">Learn More</a>
                </div>
                <div class="col-md-6">
                    <div class="stats-container">
                        <div class="row text-center">
                            <div class="col-6 mb-4">
                                <div class="stat-box">
                                    <i class="fas fa-journal-whills fa-3x mb-3"></i>
                                    <h3>50+</h3>
                                    <p>Published Journals</p>
                                </div>
                            </div>
                            <div class="col-6 mb-4">
                                <div class="stat-box">
                                    <i class="fas fa-users fa-3x mb-3"></i>
                                    <h3>1000+</h3>
                                    <p>Authors</p>
                                </div>
                            </div>
                            <div class="col-6 mb-4">
                                <div class="stat-box">
                                    <i class="fas fa-globe fa-3x mb-3"></i>
                                    <h3>30+</h3>
                                    <p>Countries</p>
                                </div>
                            </div>
                            <div class="col-6 mb-4">
                                <div class="stat-box">
                                    <i class="fas fa-file-alt fa-3x mb-3"></i>
                                    <h3>500+</h3>
                                    <p>Articles</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>