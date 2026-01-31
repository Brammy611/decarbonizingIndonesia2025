<?php
require_once 'config/database.php';
session_start();

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get current team status if form was submitted previously
$current_status = null;
$id_tim = null;

if (isset($_GET['team']) && isset($_GET['leader']) && isset($_GET['category'])) {
    $nama_tim = strtolower(trim($_GET['team']));
    $nama_leader = trim($_GET['leader']);
    $kategori = $_GET['category'];
    
    // Check team existence and get status
    $stmt = $link->prepare("SELECT id_tim FROM tim_lolos WHERE LOWER(nama_tim) = ? AND nama_leader = ? AND kategori = ?");
    $stmt->bind_param("sss", $nama_tim, $nama_leader, $kategori);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $id_tim = $result->fetch_assoc()['id_tim'];
        
        $statusQuery = $link->prepare("SELECT status, tanggal_registrasi FROM registrasi_ulang WHERE id_tim = ? ORDER BY tanggal_registrasi DESC LIMIT 1");
        $statusQuery->bind_param("i", $id_tim);
        $statusQuery->execute();
        $statusResult = $statusQuery->get_result();
        
        if ($statusResult->num_rows > 0) {
            $current_status = $statusResult->fetch_assoc();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Re-Registration - Decarbo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/registration.css">
</head>
<body>
    <?php require_once 'includes/navbar.php'; ?>

    <section class="registration-section">
        <div class="container">
            <h2 class="text-center text-dark">Re-Registration Form</h2>
            
            <div class="form-container">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Please ensure your Team Name and Leader Name match exactly as registered. Team name comparison is case-insensitive.
                </div>

                <!-- Display session messages -->
                <?php if (isset($_SESSION['register_success'])): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $_SESSION['register_success']; unset($_SESSION['register_success']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['register_error'])): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $_SESSION['register_error']; unset($_SESSION['register_error']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['email_sent'])): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-envelope me-2"></i>
                        <?php echo $_SESSION['email_sent']; unset($_SESSION['email_sent']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['email_error'])): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo $_SESSION['email_error']; unset($_SESSION['email_error']); ?>
                    </div>
                <?php endif; ?>

                <!-- Registration Status Display -->
                <?php if ($current_status): ?>
                    <div class="mb-4">
                        <div class="registration-status">
                            <?php
                            $statusClass = [
                                'pending' => 'warning',
                                'verified' => 'success',
                                'rejected' => 'danger'
                            ];
                            $statusText = [
                                'pending' => 'Pending Review',
                                'verified' => 'Registration Verified',
                                'rejected' => 'Registration Rejected - Please contact admin'
                            ];
                            $statusIcon = [
                                'pending' => 'clock',
                                'verified' => 'check-circle',
                                'rejected' => 'times-circle'
                            ];
                            
                            $status = $current_status['status'];
                            echo '<div class="alert alert-' . $statusClass[$status] . ' mb-3">
                                    <i class="fas fa-' . $statusIcon[$status] . ' me-2"></i>
                                    <strong>Registration Status:</strong> ' . $statusText[$status] . '<br>
                                    <small>Registered on: ' . date('F j, Y g:i A', strtotime($current_status['tanggal_registrasi'])) . '</small>
                                  </div>';
                            ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Show form only if not already registered or if rejected -->
                <?php if (!$current_status || $current_status['status'] === 'rejected'): ?>
                <form id="reRegForm" action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="form-section">
                        <div class="mb-3">
                            <label for="nama_tim" class="form-label">Team Name*</label>
                            <input type="text" class="form-control" id="nama_tim" name="nama_tim" 
                                   value="<?php echo isset($_GET['team']) ? htmlspecialchars($_GET['team']) : ''; ?>" required>
                            <div class="form-text">Enter your team name exactly as registered (case-insensitive)</div>
                        </div>

                        <div class="mb-3">
                            <label for="nama_leader" class="form-label">Leader Name*</label>
                            <input type="text" class="form-control" id="nama_leader" name="nama_leader" 
                                   value="<?php echo isset($_GET['leader']) ? htmlspecialchars($_GET['leader']) : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Category*</label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="">Select Category</option>
                                <option value="BCC" <?php echo (isset($_GET['category']) && $_GET['category'] === 'BCC') ? 'selected' : ''; ?>>BCC</option>
                                <option value="Paper" <?php echo (isset($_GET['category']) && $_GET['category'] === 'Paper') ? 'selected' : ''; ?>>Paper</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="bukti_pembayaran" class="form-label">Payment Proof*</label>
                            <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran" 
                                   accept=".jpg,.jpeg,.png,.pdf" required>
                            <div class="form-text">Maximum file size: 5MB (JPG, PNG, or PDF)</div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Submit Re-Registration</button>
                        </div>
                    </div>
                </form>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        Your team has already been registered. Please check the status above.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function validateForm() {
        const fileInput = document.getElementById('bukti_pembayaran');
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!fileInput.files[0]) {
            alert('Please select a file to upload');
            return false;
        }
        
        if (fileInput.files[0].size > maxSize) {
            alert('File size exceeds 5MB limit');
            return false;
        }
        
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
        if (!allowedTypes.includes(fileInput.files[0].type)) {
            alert('Please upload JPG, PNG, or PDF file only');
            return false;
        }
        
        return true;
    }

    // Redirect based on category selection
    document.getElementById('reRegForm').addEventListener('submit', function(event) {
        const category = document.getElementById('kategori').value;
        
        if (category === "Paper") {
            this.action = "handlers/registerPaper.php";
        } else if (category === "BCC") {
            this.action = "handlers/registerBCC.php";
        } else {
            event.preventDefault();
            alert("Please select a category.");
            return false;
        }
        
        return validateForm();
    });

    // Real-time file validation
    document.getElementById('bukti_pembayaran').addEventListener('change', function() {
        const fileInput = this;
        const fileSize = fileInput.files[0]?.size;
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        if (fileSize > maxSize) {
            alert('File size exceeds 5MB limit. Please choose a smaller file.');
            fileInput.value = '';
        }
    });
    </script>
</body>
</html>