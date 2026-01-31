<?php
require_once 'config/database.php';

// Fetch active journals for dropdown
$journals = $conn->query("SELECT id, judul FROM jurnal WHERE status = 'active' ORDER BY judul");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jurnal_id = $_POST['jurnal_id'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $email = $_POST['email'];
    
    // Handle file upload
    $file = $_FILES['artikel_file'];
    $allowed_types = ['application/pdf'];
    $max_size = 10 * 1024 * 1024; // 10MB
    
    if (!in_array($file['type'], $allowed_types)) {
        $error = "Only PDF files are allowed";
    } elseif ($file['size'] > $max_size) {
        $error = "File size must not exceed 10MB";
    } else {
        $upload_dir = 'uploads/articles/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $filename = time() . '_' . $file['name'];
        
        if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
            $stmt = $conn->prepare("INSERT INTO artikel_masuk (jurnal_id, judul, penulis, email, file_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $jurnal_id, $judul, $penulis, $email, $filename);
            
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Error saving submission";
            }
        } else {
            $error = "Error uploading file";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Article - Scientific Publisher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <section class="submit-article py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title mb-0">Submit Your Article</h3>
                        </div>
                        <div class="card-body">
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <?php if (isset($success)): ?>
                                <div class="alert alert-success">
                                    Article submitted successfully! We will review your submission.
                                </div>
                            <?php endif; ?>

                            <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                                <div class="mb-3">
                                    <label for="jurnal_id" class="form-label">Select Journal*</label>
                                    <select class="form-select" id="jurnal_id" name="jurnal_id" required>
                                        <option value="">Choose a journal...</option>
                                        <?php while($journal = $journals->fetch_assoc()): ?>
                                            <option value="<?php echo $journal['id']; ?>"
                                                <?php echo isset($_GET['journal']) && $_GET['journal'] == $journal['id'] ? 'selected' : ''; ?>>
                                                <?php echo $journal['judul']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="judul" class="form-label">Article Title*</label>
                                    <input type="text" class="form-control" id="judul" name="judul" required>
                                </div>

                                <div class="mb-3">
                                    <label for="penulis" class="form-label">Author Name(s)*</label>
                                    <input type="text" class="form-control" id="penulis" name="penulis" required>
                                    <div class="form-text">For multiple authors, separate with semicolons (;)</div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Contact Email*</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>

                                <div class="mb-3">
                                    <label for="artikel_file" class="form-label">Article File (PDF)*</label>
                                    <input type="file" class="form-control" id="artikel_file" name="artikel_file" accept=".pdf" required>
                                    <div class="form-text">Maximum file size: 10MB</div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Submit Article</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function validateForm() {
        const fileInput = document.getElementById('artikel_file');
        const maxSize = 10 * 1024 * 1024; // 10MB
        
        if (fileInput.files[0].size > maxSize) {
            alert('File size must not exceed 10MB');
            return false;
        }
        
        return true;
    }
    </script>
</body>
</html>