<?php
require_once '../../config/database.php';
session_start();

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../admin-login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    $abstrak = $_POST['abstrak'];
    $kategori = $_POST['kategori'];
    
    // Handle PDF upload
    $file = $_FILES['jurnal_file'];
    $allowed_types = ['application/pdf'];
    $max_size = 10 * 1024 * 1024; // 10MB
    
    if (!in_array($file['type'], $allowed_types)) {
        $error = "Only PDF files are allowed";
    } elseif ($file['size'] > $max_size) {
        $error = "File size must not exceed 10MB";
    } else {
        $upload_dir = '../../uploads/journals/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $filename = time() . '_' . $file['name'];
        
        if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
            $stmt = $link->prepare("INSERT INTO jurnal (judul, penulis, tahun, abstrak, file_path, kategori) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $judul, $penulis, $tahun, $abstrak, $filename, $kategori);
            
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Error saving journal";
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
    <title>Add New Journal - Decarbonizing Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <?php include '../../includes/admin-navbar.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">Add New Journal</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success">Journal added successfully!</div>
                        <?php endif; ?>

                        <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Title*</label>
                                <input type="text" class="form-control" id="judul" name="judul" required>
                            </div>

                            <div class="mb-3">
                                <label for="penulis" class="form-label">Author(s)*</label>
                                <input type="text" class="form-control" id="penulis" name="penulis" required>
                            </div>

                            <div class="mb-3">
                                <label for="tahun" class="form-label">Year*</label>
                                <input type="number" class="form-control" id="tahun" name="tahun" 
                                       min="2000" max="<?php echo date('Y'); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="kategori" class="form-label">Category*</label>
                                <select class="form-select" id="kategori" name="kategori" required>
                                    <option value="">Select Category</option>
                                    <option value="BCC">BCC</option>
                                    <option value="Paper">Paper</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="abstrak" class="form-label">Abstract*</label>
                                <textarea class="form-control" id="abstrak" name="abstrak" rows="5" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="jurnal_file" class="form-label">Journal File (PDF)*</label>
                                <input type="file" class="form-control" id="jurnal_file" name="jurnal_file" accept=".pdf" required>
                                <div class="form-text">Maximum file size: 10MB</div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Add Journal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function validateForm() {
        const fileInput = document.getElementById('jurnal_file');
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