<?php
require_once '../config/database.php';

// Fetch all published journals ordered by year
$query = "SELECT id, judul, penulis, tahun, abstrak FROM jurnals 
          WHERE status = 'published' 
          ORDER BY tahun DESC, tanggal_upload DESC";
$result = $link->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journals - Decarbonizing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container py-5">
        <h2 class="mb-4">Published Journals</h2>
        
        <div class="row">
            <?php while($journal = $result->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($journal['judul']); ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted">
                            By: <?php echo htmlspecialchars($journal['penulis']); ?> (<?php echo $journal['tahun']; ?>)
                        </h6>
                        <p class="card-text">
                            <?php echo substr(htmlspecialchars($journal['abstrak']), 0, 200); ?>...
                        </p>
                        <a href="detail.php?id=<?php echo $journal['id']; ?>" 
                           class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>