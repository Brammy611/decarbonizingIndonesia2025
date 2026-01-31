<?php
require_once 'config/database.php';

// Fetch all active journals
$journals = $conn->query("SELECT * FROM jurnal WHERE status = 'active' ORDER BY published_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journals - Scientific Publisher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <section class="journals-section py-5">
        <div class="container">
            <h2 class="text-center mb-4">Our Journals</h2>
            
            <div class="row">
                <?php while($journal = $journals->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="uploads/covers/<?php echo $journal['cover_image']; ?>" 
                             class="card-img-top" alt="<?php echo $journal['judul']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $journal['judul']; ?></h5>
                            <p class="card-text"><?php echo substr($journal['deskripsi'], 0, 150); ?>...</p>
                            <p class="text-muted">ISSN: <?php echo $journal['issn']; ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="journal-detail.php?id=<?php echo $journal['id']; ?>" 
                                   class="btn btn-primary">View Details</a>
                                <a href="submit-article.php?journal=<?php echo $journal['id']; ?>" 
                                   class="btn btn-outline-primary">Submit Article</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>