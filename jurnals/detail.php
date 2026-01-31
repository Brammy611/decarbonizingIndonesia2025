<?php
require_once '../config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];
$stmt = $link->prepare("SELECT * FROM jurnal WHERE id = ? AND status = 'published'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit();
}

$journal = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($journal['judul']); ?> - Decarbonizing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container py-5">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title"><?php echo htmlspecialchars($journal['judul']); ?></h2>
                <div class="text-muted mb-3">
                    By: <?php echo htmlspecialchars($journal['penulis']); ?><br>
                    Published: <?php echo $journal['tahun']; ?>
                </div>
                
                <h5>Abstract</h5>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($journal['abstrak'])); ?></p>
                
                <div class="mt-4">
                    <a href="../uploads/journals/<?php echo $journal['file_path']; ?>" 
                       class="btn btn-primary" target="_blank">
                        <i class="fas fa-file-pdf me-2"></i>Download PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>