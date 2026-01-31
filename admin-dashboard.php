<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit();
}

// Fetch counts for dashboard
$bccCount = $link->query("SELECT COUNT(*) FROM tim_lolos WHERE kategori = 'BCC'")->fetch_row()[0];
$paperCount = $link->query("SELECT COUNT(*) FROM tim_lolos WHERE kategori = 'Paper'")->fetch_row()[0];
$bccCountTeams = $link->query("SELECT COUNT(*) FROM bcc_regis")->fetch_row()[0];
$paperCountTeams = $link->query("SELECT COUNT(*) FROM paper_regis")->fetch_row()[0];

// Get submission counts
$bccSubmissionCount = $link->query("SELECT COUNT(*) FROM bcc_submissions")->fetch_row()[0];
$paperSubmissionCount = $link->query("SELECT COUNT(*) FROM paper_submissions")->fetch_row()[0];
$totalSubmissions = $bccSubmissionCount + $paperSubmissionCount;

// Get re-registration count
$reregCount = $link->query("SELECT COUNT(*) FROM registrasi_ulang")->fetch_row()[0];

// Get verified teams count
$verifiedBccCount = $link->query("SELECT COUNT(*) FROM registrasi_ulang r JOIN tim_lolos t ON r.id_tim = t.id_tim WHERE r.status = 'verified' AND t.kategori = 'BCC'")->fetch_row()[0];
$verifiedPaperCount = $link->query("SELECT COUNT(*) FROM registrasi_ulang r JOIN tim_lolos t ON r.id_tim = t.id_tim WHERE r.status = 'verified' AND t.kategori = 'Paper'")->fetch_row()[0];

// Fetch BCC Teams
$bccTeams = $link->query("SELECT * FROM bcc_regis ORDER BY submitted_at DESC");

// Fetch Paper Teams
$paperTeams = $link->query("SELECT * FROM paper_regis ORDER BY submitted_at DESC");

// Fetch Submissions
$submissions = $link->query("
    SELECT 
        id,
        team_name,
        leader_name,
        paper_file AS file,
        submitted_at,
        status,
        'Paper' AS category
    FROM paper_submissions

    UNION ALL

    SELECT 
        id,
        team_name,
        leader_name,
        infographic_file AS file,
        submitted_at,
        status,
        'BCC' AS category
    FROM bcc_submissions

    ORDER BY submitted_at DESC
");

$verifiedFinalTeams = $link->query("
    SELECT 
        tf.id_tim,
        tf.nama_tim,
        tf.nama_leader,
        tf.kategori,
        tf.tanggal_kualifikasi,
        rf.id_registrasi,
        rf.bukti_pembayaran,
        rf.status,
        rf.tanggal_registrasi,
        rf.updated_at,
        rf.catatan_admin
    FROM tim_final tf
    INNER JOIN registrasi_final rf ON tf.id_tim = rf.id_tim
    WHERE rf.status = 'verified'
    ORDER BY tf.kategori, tf.nama_tim
");

// Hitung total tim verified per kategori
$verifiedBccFinal = $link->query("
    SELECT COUNT(*) FROM tim_final tf 
    INNER JOIN registrasi_final rf ON tf.id_tim = rf.id_tim 
    WHERE rf.status = 'verified' AND tf.kategori = 'BCC'
")->fetch_row()[0];

$verifiedPaperFinal = $link->query("
    SELECT COUNT(*) FROM tim_final tf 
    INNER JOIN registrasi_final rf ON tf.id_tim = rf.id_tim 
    WHERE rf.status = 'verified' AND tf.kategori = 'Paper'
")->fetch_row()[0];

$totalVerifiedFinal = $verifiedBccFinal + $verifiedPaperFinal;

// Get recent activities (last 10 registrations/submissions)
$recentActivities = $link->query("
    SELECT 'BCC Registration' as type, team_name, leader_name, submitted_at, 'bcc' as category 
    FROM bcc_regis 
    UNION ALL
    SELECT 'Paper Registration' as type, team_name, leader_name, submitted_at, 'paper' as category 
    FROM paper_regis 
    UNION ALL
    SELECT 'BCC Submission' as type, team_name, leader_name, submitted_at, 'bcc' as category 
    FROM bcc_submissions 
    UNION ALL
    SELECT 'Paper Submission' as type, team_name, leader_name, submitted_at, 'paper' as category 
    FROM paper_submissions 
    ORDER BY submitted_at DESC 
    LIMIT 10
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Decarbo</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="images/decarbo_logo_greener_png.png" type="image/png">
    
    <style>
        :root {
            --primary-color: #319E80;
            --secondary-color: #88c5b1;
            --accent-color: #2c7a68;
            --light-bg: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --border-radius: 12px;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--light-bg);
            font-size: 14px;
        }

        .sidebar {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            min-height: 100vh;
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.9);
            padding: 12px 20px;
            margin: 3px 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }

        .main-content {
            background-color: var(--light-bg);
            min-height: 100vh;
        }

        .top-bar {
            background: white;
            padding: 15px 0;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border: none;
            padding: 12px;
            font-size: 13px;
        }

        .table td {
            padding: 12px;
            vertical-align: middle;
            border-color: #f3f4f6;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9fafb;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 6px;
        }

        .btn-primary:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            transform: translateY(-1px);
        }

        .stat-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: 500;
        }

        .badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            font-weight: 500;
        }

        .activity-card {
            max-height: 400px;
            overflow-y: auto;
        }

        .activity-item {
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 16px;
        }

        .activity-icon.bcc {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }

        .activity-icon.paper {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
        }

        .search-box {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 20px;
        }

        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .quick-stat {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            text-align: center;
        }

        .quick-stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .quick-stat-label {
            font-size: 0.85rem;
            color: #6b7280;
            margin-top: 5px;
        }

        .btn-group-sm > .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        .table-responsive {
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                z-index: 1000;
                width: 250px;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stat-card {
                margin-bottom: 15px;
            }
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }

        .filter-section {
            background: white;
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            box-shadow: var(--card-shadow);
        }

        .export-btn {
            background: #10b981;
            border-color: #10b981;
            color: white;
        }

        .export-btn:hover {
            background: #059669;
            border-color: #059669;
        }
    </style>
</head>
<body>

<!-- Toast Container -->
<div class="toast-container"></div>

<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar p-3" id="sidebar">
            <div class="text-center mb-4">
                <h4 class="mb-0">
                    <!-- <i class="fas fa-leaf me-2"></i> -->
                    <img src="images/Logo Decarbonizing Putih.png" alt="Logo" class="me-2" style="height: 100px; width: 100px; object-fit: cover; border-radius: 5px;">
                    Decarbonizing Admin
                </h4>
                <small class="opacity-75">Management Panel</small>
            </div>
            
            <nav class="nav flex-column">
                <a class="nav-link active" href="#" data-bs-toggle="tab" data-bs-target="#dashboard">
                    <i class="fas fa-home me-2"></i> Dashboard
                </a>
                <a class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#bcc">
                    <i class="fas fa-business-time me-2"></i> BCC Teams
                    <span class="badge bg-light text-dark ms-auto"><?php echo $bccCountTeams; ?></span>
                </a>
                <a class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#paper">
                    <i class="fas fa-file-alt me-2"></i> Paper Teams
                    <span class="badge bg-light text-dark ms-auto"><?php echo $paperCountTeams; ?></span>
                </a>
                <a class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#submissions">
                    <i class="fas fa-folder me-2"></i> Submissions
                    <span class="badge bg-light text-dark ms-auto"><?php echo $totalSubmissions; ?></span>
                </a>
                <a class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#reregistration">
                    <i class="fas fa-redo me-2"></i> Re-Registration
                    <span class="badge bg-light text-dark ms-auto"><?php echo $reregCount; ?></span>
                </a>
                <hr class="my-3 opacity-50">
                <a class="nav-link" href="admin-logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-link d-md-none me-3" onclick="toggleSidebar()">
                                <i class="fas fa-bars"></i>
                            </button>
                            <h5 class="mb-0 text-muted">Welcome back, Admin</h5>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-muted me-3">
                                <i class="fas fa-calendar me-1"></i>
                                <?php echo date('M d, Y'); ?>
                            </span>
                            <span class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                <span id="currentTime"></span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <div class="tab-content">
                    <!-- Dashboard Tab -->
                    <div class="tab-pane fade show active" id="dashboard">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="mb-0">Dashboard Overview</h2>
                            <button class="btn btn-outline-primary" onclick="refreshDashboard()">
                                <i class="fas fa-sync-alt me-2"></i>Refresh
                            </button>
                        </div>

                        <!-- Main Stats -->
                        <div class="row mb-4">
                            <div class="col-md-3 mb-3">
                                <div class="card stat-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-business-time fa-3x mb-3 opacity-75"></i>
                                        <div class="stat-number"><?php echo $bccCountTeams; ?></div>
                                        <div class="stat-label">BCC Teams</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card stat-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-file-alt fa-3x mb-3 opacity-75"></i>
                                        <div class="stat-number"><?php echo $paperCountTeams; ?></div>
                                        <div class="stat-label">Paper Teams</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card stat-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-folder fa-3x mb-3 opacity-75"></i>
                                        <div class="stat-number"><?php echo $totalSubmissions; ?></div>
                                        <div class="stat-label">Total Submissions</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card stat-card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-redo fa-3x mb-3 opacity-75"></i>
                                        <div class="stat-number"><?php echo $reregCount; ?></div>
                                        <div class="stat-label">Re-Registrations</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="quick-stats">
                            <div class="quick-stat">
                                <div class="quick-stat-number"><?php echo $verifiedBccCount; ?></div>
                                <div class="quick-stat-label">Verified BCC Teams</div>
                            </div>
                            <div class="quick-stat">
                                <div class="quick-stat-number"><?php echo $verifiedPaperCount; ?></div>
                                <div class="quick-stat-label">Verified Paper Teams</div>
                            </div>
                            <div class="quick-stat">
                                <div class="quick-stat-number"><?php echo $bccSubmissionCount; ?></div>
                                <div class="quick-stat-label">BCC Submissions</div>
                            </div>
                            <div class="quick-stat">
                                <div class="quick-stat-number"><?php echo $paperSubmissionCount; ?></div>
                                <div class="quick-stat-label">Paper Submissions</div>
                            </div>
                        </div>

                        <!-- Recent Activities -->
                        <div class="row">
                            <div class="col-lg-8 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-clock me-2"></i>Recent Activities
                                        </h6>
                                    </div>
                                    <div class="card-body activity-card">
                                        <?php while($activity = $recentActivities->fetch_assoc()): ?>
                                        <div class="activity-item">
                                            <div class="activity-icon <?php echo $activity['category']; ?>">
                                                <i class="fas <?php echo $activity['category'] == 'bcc' ? 'fa-business-time' : 'fa-file-alt'; ?>"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-semibold"><?php echo htmlspecialchars($activity['team_name']); ?></div>
                                                <div class="text-muted small">
                                                    <?php echo $activity['type']; ?> by <?php echo htmlspecialchars($activity['leader_name']); ?>
                                                </div>
                                            </div>
                                            <div class="text-muted small">
                                                <?php echo date('M d, H:i', strtotime($activity['submitted_at'])); ?>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-chart-pie me-2"></i>Registration Status
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="small">BCC Verified</span>
                                                <span class="small"><?php echo $verifiedBccCount; ?>/<?php echo $bccCount; ?></span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-success" style="width: <?php echo $bccCount > 0 ? ($verifiedBccCount / $bccCount) * 100 : 0; ?>%"></div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="small">Paper Verified</span>
                                                <span class="small"><?php echo $verifiedPaperCount; ?>/<?php echo $paperCount; ?></span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-info" style="width: <?php echo $paperCount > 0 ? ($verifiedPaperCount / $paperCount) * 100 : 0; ?>%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BCC Teams Tab -->
                    <div class="tab-pane fade" id="bcc">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">BCC Teams Management</h3>
                            <button class="btn export-btn" onclick="exportToExcel('bcc')">
                                <i class="fas fa-file-excel me-2"></i>Export to Excel
                            </button>
                        </div>

                        <div class="filter-section">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="bccSearch" placeholder="Search teams...">
                                </div>
                                <div class="col-md-3">
                                    <!-- Dropdown status dihapus -->
                                </div>
                                <div class="col-md-3">
                                    <div class="text-end">
                                        <small class="text-muted">Total: <strong><?php echo $bccCount; ?></strong> teams</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0" id="bccTable">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Team Name</th>
                                                <th>Institution</th>
                                                <th>Leader</th>
                                                <th>Email</th>
                                                <th>Submitted</th>
                                                <th>Actions</th> <!-- Kolom Status dihapus -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $bccTeams = $link->query("SELECT * FROM bcc_regis ORDER BY submitted_at DESC");
                                            while($team = $bccTeams->fetch_assoc()): 
                                            ?>
                                                <tr>
                                                    <td><?php echo $team['id']; ?></td>
                                                    <td>
                                                        <div class="fw-semibold"><?php echo htmlspecialchars($team['team_name']); ?></div>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($team['university']); ?></td>
                                                    <td><?php echo htmlspecialchars($team['leader_name']); ?></td>
                                                    <td><small><?php echo htmlspecialchars($team['leader_email']); ?></small></td>
                                                    <td><small><?php echo date('M d, Y H:i', strtotime($team['submitted_at'])); ?></small></td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <button class="btn btn-outline-primary" onclick="viewTeam('bcc', <?php echo $team['id']; ?>)" title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <button class="btn btn-outline-success" onclick="verifyTeam('bcc', <?php echo $team['id']; ?>)" title="Verify Team">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                            <button class="btn btn-outline-danger" onclick="deleteTeam('bcc', <?php echo $team['id']; ?>)" title="Delete Team">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Paper Teams Tab -->
                    <div class="tab-pane fade" id="paper">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Paper Teams Management</h3>
                            <button class="btn export-btn" onclick="exportToExcel('paper')">
                                <i class="fas fa-file-excel me-2"></i>Export to Excel
                            </button>
                        </div>

                        <div class="filter-section">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="paperSearch" placeholder="Search teams...">
                                </div>
                                <div class="col-md-3">
                                    <!-- Dropdown status dihapus -->
                                </div>
                                <div class="col-md-3">
                                    <div class="text-end">
                                        <small class="text-muted">Total: <strong><?php echo $paperCount; ?></strong> teams</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0" id="paperTable">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Team Name</th>
                                                <th>Institution</th>
                                                <th>Leader</th>
                                                <th>Email</th>
                                                <th>Submitted</th>
                                                <th>Actions</th> <!-- Kolom Status dihapus -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $paperTeams = $link->query("SELECT * FROM paper_regis ORDER BY submitted_at DESC");
                                            while($team = $paperTeams->fetch_assoc()): 
                                            ?>
                                                <tr>
                                                    <td><?php echo $team['id']; ?></td>
                                                    <td>
                                                        <div class="fw-semibold"><?php echo htmlspecialchars($team['team_name']); ?></div>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($team['university']); ?></td>
                                                    <td><?php echo htmlspecialchars($team['leader_name']); ?></td>
                                                    <td><small><?php echo htmlspecialchars($team['leader_email']); ?></small></td>
                                                    <td><small><?php echo date('M d, Y H:i', strtotime($team['submitted_at'])); ?></small></td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <button class="btn btn-outline-primary" onclick="viewTeam('paper', <?php echo $team['id']; ?>)" title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <button class="btn btn-outline-success" onclick="verifyTeam('paper', <?php echo $team['id']; ?>)" title="Verify Team">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                            <button class="btn btn-outline-danger" onclick="deleteTeam('paper', <?php echo $team['id']; ?>)" title="Delete Team">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submissions Tab -->
                    <div class="tab-pane fade" id="submissions">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Submissions Management</h3>
                            <button class="btn export-btn" onclick="exportToExcel('submissions')">
                                <i class="fas fa-file-excel me-2"></i>Export to Excel
                            </button>
                        </div>

                        <div class="filter-section">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" id="submissionSearch" placeholder="Search submissions...">
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select" id="categoryFilter">
                                        <option value="">All Categories</option>
                                        <option value="BCC">BCC</option>
                                        <option value="Paper">Paper</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" id="submissionStatusFilter">
                                        <option value="">All Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-end">
                                        <small class="text-muted">Total: <strong><?php echo $totalSubmissions; ?></strong> submissions</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0" id="submissionsTable">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Category</th>
                                                <th>Team Name</th>
                                                <th>Leader</th>
                                                <th>File</th>
                                                <th>Submitted</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            // Reset pointer for submissions
                                            $submissions = $link->query("
                                                SELECT 
                                                    id,
                                                    team_name,
                                                    leader_name,
                                                    paper_file AS file,
                                                    submitted_at,
                                                    status,
                                                    'Paper' AS category
                                                FROM paper_submissions

                                                UNION ALL

                                                SELECT 
                                                    id,
                                                    team_name,
                                                    leader_name,
                                                    infographic_file AS file,
                                                    submitted_at,
                                                    status,
                                                    'BCC' AS category
                                                FROM bcc_submissions

                                                ORDER BY submitted_at DESC
                                            ");
                                            while($submission = $submissions->fetch_assoc()): 
                                            ?>
                                            <tr data-category="<?php echo $submission['category']; ?>" data-status="<?php echo $submission['status']; ?>">
                                                <td><?php echo $submission['id']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $submission['category'] == 'BCC' ? 'info' : 'primary'; ?>">
                                                        <?php echo $submission['category']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($submission['team_name']); ?></div>
                                                </td>
                                                <td><?php echo htmlspecialchars($submission['leader_name']); ?></td>
                                                <td>
                                                    <?php if ($submission['file']): ?>
                                                        <?php
                                                            if ($submission['category'] === 'Paper') {
                                                                $filePath = 'uploads/paper_submissions/' . $submission['file'];
                                                            } elseif ($submission['category'] === 'BCC') {
                                                                $filePath = 'uploads/bcc_submissions/' . $submission['file'];
                                                            } else {
                                                                $filePath = '#';
                                                            }
                                                        ?>
                                                        <a href="<?php echo $filePath; ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                                            <i class="fas fa-download me-1"></i>Download
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted small">No file</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <small><?php echo date('M d, Y H:i', strtotime($submission['submitted_at'])); ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $submission['status'] == 'approved' ? 'success' : ($submission['status'] == 'rejected' ? 'danger' : 'warning'); ?>">
                                                        <?php echo ucfirst($submission['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button class="btn btn-outline-success" onclick="updateSubmissionStatus('<?php echo $submission['category']; ?>', <?php echo $submission['id']; ?>, 'approved')" title="Approve">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button class="btn btn-outline-danger" onclick="updateSubmissionStatus('<?php echo $submission['category']; ?>', <?php echo $submission['id']; ?>, 'rejected')" title="Reject">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                        <button class="btn btn-outline-warning" onclick="updateSubmissionStatus('<?php echo $submission['category']; ?>', <?php echo $submission['id']; ?>, 'pending')" title="Set Pending">
                                                            <i class="fas fa-clock"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Re-Registration Tab -->
                    <div class="tab-pane fade" id="reregistration">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Re-Registration Management</h3>
                            <button class="btn export-btn" onclick="exportToExcel('reregistration')">
                                <i class="fas fa-file-excel me-2"></i>Export to Excel
                            </button>
                        </div>

                        <div class="filter-section">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="reregSearch" placeholder="Search re-registrations...">
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" id="reregStatusFilter">
                                        <option value="">All Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="verified">Verified</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-end">
                                        <small class="text-muted">Total: <strong><?php echo $reregCount; ?></strong> re-registrations</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0" id="reregistrationTable">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Team Name</th>
                                                <th>Leader Name</th>
                                                <th>Category</th>
                                                <th>Payment Proof</th>
                                                <th>Submitted At</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $reregQuery = $link->query("
                                                SELECT r.*, t.kategori, t.nama_tim, t.nama_leader 
                                                FROM registrasi_ulang r 
                                                JOIN tim_lolos t ON r.id_tim = t.id_tim 
                                                ORDER BY r.tanggal_registrasi DESC
                                            ");
                                            while($rereg = $reregQuery->fetch_assoc()):
                                            ?>
                                            <tr data-status="<?php echo $rereg['status']; ?>">
                                                <td><?php echo $rereg['id_registrasi']; ?></td>
                                                <td>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($rereg['nama_tim']); ?></div>
                                                </td>
                                                <td><?php echo htmlspecialchars($rereg['nama_leader']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo strtolower($rereg['kategori']) == 'bcc' ? 'info' : 'primary'; ?>">
                                                        <?php echo $rereg['kategori']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="uploads/reregistration/<?php echo $rereg['bukti_pembayaran']; ?>" 
                                                       class="btn btn-sm btn-outline-primary" target="_blank">
                                                        <i class="fas fa-download me-1"></i>Download
                                                    </a>
                                                </td>
                                                <td>
                                                    <small><?php echo date('M d, Y H:i', strtotime($rereg['tanggal_registrasi'])); ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $rereg['status'] == 'verified' ? 'success' : 
                                                            ($rereg['status'] == 'rejected' ? 'danger' : 'warning'); ?>">
                                                        <?php echo ucfirst($rereg['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button class="btn btn-outline-success" 
                                                                onclick="updateReregStatus(<?php echo $rereg['id_registrasi']; ?>, 'verified')" 
                                                                title="Verify">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button class="btn btn-outline-danger" 
                                                                onclick="updateReregStatus(<?php echo $rereg['id_registrasi']; ?>, 'rejected')" 
                                                                title="Reject">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Global variables
let currentTab = 'dashboard';

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    updateTime();
    setInterval(updateTime, 1000);
    initializeFilters();
    initializeTooltips();
});

// Update current time
function updateTime() {
    const now = new Date();
    const timeStr = now.toLocaleTimeString('en-US', { 
        hour12: false,
        hour: '2-digit',
        minute: '2-digit'
    });
    document.getElementById('currentTime').textContent = timeStr;
}

// Initialize tooltips
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Show toast notification
function showToast(message, type = 'success') {
    const toastContainer = document.querySelector('.toast-container');
    const toastId = 'toast-' + Date.now();
    
    const toastHTML = `
        <div class="toast align-items-center text-white bg-${type} border-0" role="alert" id="${toastId}">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    const toast = new bootstrap.Toast(document.getElementById(toastId));
    toast.show();
    
    // Remove toast element after it's hidden
    document.getElementById(toastId).addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

// Toggle sidebar for mobile
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('show');
}

// Refresh dashboard
function refreshDashboard() {
    showToast('Refreshing dashboard...', 'info');
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Initialize search and filter functionality
function initializeFilters() {
    // BCC Teams filters
    setupTableFilter('bccSearch', 'bccStatusFilter', 'bccTable');
    
    // Paper Teams filters
    setupTableFilter('paperSearch', 'paperStatusFilter', 'paperTable');
    
    // Submissions filters
    setupSubmissionFilter();
    
    // Re-registration filters
    setupTableFilter('reregSearch', 'reregStatusFilter', 'reregistrationTable');
}

// Generic table filter setup
function setupTableFilter(searchId, statusFilterId, tableId) {
    const searchInput = document.getElementById(searchId);
    const statusFilter = document.getElementById(statusFilterId);
    
    if (searchInput) {
        searchInput.addEventListener('keyup', () => filterTable(tableId, searchId, statusFilterId));
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', () => filterTable(tableId, searchId, statusFilterId));
    }
}

// Filter table function
function filterTable(tableId, searchId, statusFilterId) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const searchTerm = document.getElementById(searchId)?.value.toLowerCase() || '';
    const statusFilter = document.getElementById(statusFilterId)?.value || '';
    const rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const status = row.getAttribute('data-status') || '';
        
        const matchesSearch = text.includes(searchTerm);
        const matchesStatus = !statusFilter || status === statusFilter;
        
        row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
    });
}

// Submission filter with category
function setupSubmissionFilter() {
    const searchInput = document.getElementById('submissionSearch');
    const categoryFilter = document.getElementById('categoryFilter');
    const statusFilter = document.getElementById('submissionStatusFilter');
    
    [searchInput, categoryFilter, statusFilter].forEach(element => {
        if (element) {
            element.addEventListener('keyup' in element ? 'keyup' : 'change', filterSubmissions);
        }
    });
}

function filterSubmissions() {
    const searchTerm = document.getElementById('submissionSearch')?.value.toLowerCase() || '';
    const categoryFilter = document.getElementById('categoryFilter')?.value || '';
    const statusFilter = document.getElementById('submissionStatusFilter')?.value || '';
    const rows = document.querySelectorAll('#submissionsTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const category = row.getAttribute('data-category') || '';
        const status = row.getAttribute('data-status') || '';
        
        const matchesSearch = text.includes(searchTerm);
        const matchesCategory = !categoryFilter || category === categoryFilter;
        const matchesStatus = !statusFilter || status === statusFilter;
        
        row.style.display = (matchesSearch && matchesCategory && matchesStatus) ? '' : 'none';
    });
}

// Team management functions
function viewTeam(category, id) {
    window.location.href = `view-team.php?category=${category}&id=${id}`;
}

function verifyTeam(category, id) {
    if(confirm('Are you sure you want to verify this team?')) {
        const button = event.target.closest('button');
        button.classList.add('loading');
        
        fetch(`handlers/verify-team.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                category: category,
                id: id
            })
        })
        .then(response => response.json())
        .then(data => {
            button.classList.remove('loading');
            if(data.success) {
                showToast('Team verified successfully!', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast('Error verifying team: ' + (data.message || 'Unknown error'), 'danger');
            }
        })
        .catch(error => {
            button.classList.remove('loading');
            console.error('Error:', error);
            showToast('Error verifying team', 'danger');
        });
    }
}

function deleteTeam(category, id) {
    if(confirm('Are you sure you want to delete this team? This action cannot be undone.')) {
        const button = event.target.closest('button');
        button.classList.add('loading');
        
        fetch(`handlers/delete-team.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                category: category,
                id: id
            })
        })
        .then(response => response.json())
        .then(data => {
            button.classList.remove('loading');
            if(data.success) {
                showToast('Team deleted successfully!', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast('Error deleting team: ' + (data.message || 'Unknown error'), 'danger');
            }
        })
        .catch(error => {
            button.classList.remove('loading');
            console.error('Error:', error);
            showToast('Error deleting team', 'danger');
        });
    }
}

// Submission management functions
function updateSubmissionStatus(category, id, status) {
    const statusText = status.charAt(0).toUpperCase() + status.slice(1);
    if(confirm(`Are you sure you want to ${statusText.toLowerCase()} this submission?`)) {
        const button = event.target.closest('button');
        button.classList.add('loading');
        
        fetch(`handlers/update-submission-status.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                category: category,
                id: id,
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            button.classList.remove('loading');
            if(data.success) {
                showToast(`Submission ${statusText.toLowerCase()} successfully!`, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast('Error updating submission: ' + (data.message || 'Unknown error'), 'danger');
            }
        })
        .catch(error => {
            button.classList.remove('loading');
            console.error('Error:', error);
            showToast('Error updating submission', 'danger');
        });
    }
}

// Re-registration management
function updateReregStatus(id, status) {
    const statusText = status.charAt(0).toUpperCase() + status.slice(1);
    if(confirm(`Are you sure you want to ${statusText.toLowerCase()} this re-registration?`)) {
        const button = event.target.closest('button');
        button.classList.add('loading');
        
        fetch('handlers/update-rereg-status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                id: id,
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            button.classList.remove('loading');
            if(data.success) {
                showToast(`Re-registration ${statusText.toLowerCase()} successfully!`, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast('Error updating status: ' + (data.message || 'Unknown error'), 'danger');
            }
        })
        .catch(error => {
            button.classList.remove('loading');
            console.error('Error:', error);
            showToast('Error updating status', 'danger');
        });
    }
}

// Export functions
function exportToExcel(type) {
    showToast('Preparing export...', 'info');
    window.location.href = `handlers/export-excel.php?type=${type}`;
}

// Handle tab changes
document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
    tab.addEventListener('shown.bs.tab', function(e) {
        currentTab = e.target.getAttribute('data-bs-target').replace('#', '');
        
        // Update active nav link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });
        e.target.classList.add('active');
    });
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = e.target.closest('[onclick="toggleSidebar()"]');
    
    if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !toggleBtn) {
        sidebar.classList.remove('show');
    }
});

// Handle window resize
window.addEventListener('resize', function() {
    const sidebar = document.getElementById('sidebar');
    if (window.innerWidth > 768) {
        sidebar.classList.remove('show');
    }
});
</script>

</body>
</html>