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

// Get semifinal submission counts
$semifinalBccCount = $link->query("SELECT COUNT(*) FROM semifinal_submission WHERE kategori = 'BCC'")->fetch_row()[0];
$semifinalPaperCount = $link->query("SELECT COUNT(*) FROM semifinal_submission WHERE kategori = 'Paper'")->fetch_row()[0];
$totalSemifinalSubmissions = $semifinalBccCount + $semifinalPaperCount;

// Get re-registration count
$reregCount = $link->query("SELECT COUNT(*) FROM registrasi_ulang")->fetch_row()[0];

// Get final team and registration counts
$finalTeamCount = $link->query("SELECT COUNT(*) FROM tim_final")->fetch_row()[0];
$finalRegCount = $link->query("SELECT COUNT(*) FROM registrasi_final")->fetch_row()[0];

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

// Fetch Semifinal Submissions
$semifinalSubmissions = $link->query("
    SELECT 
        s.id,
        s.id_tim,
        s.file_path,
        s.kategori,
        s.status,
        s.submitted_at,
        t.nama_tim,
        t.nama_leader
    FROM semifinal_submission s
    JOIN tim_lolos t ON s.id_tim = t.id_tim
    ORDER BY s.submitted_at DESC
");

// Fetch Final Teams
$finalTeams = $link->query("
    SELECT 
        tf.id_tim, 
        tf.nama_tim, 
        tf.nama_leader, 
        tf.kategori, 
        tf.tanggal_kualifikasi,
        rf.status AS registration_status
    FROM tim_final tf
    LEFT JOIN registrasi_final rf ON tf.id_tim = rf.id_tim
    ORDER BY tf.tanggal_kualifikasi DESC
");

// Fetch Final Registrations
$finalRegistrations = $link->query("
    SELECT 
        rf.id_registrasi, 
        rf.id_tim,
        rf.bukti_pembayaran,
        rf.status,
        rf.tanggal_registrasi,
        rf.updated_at,
        rf.catatan_admin,
        tf.nama_tim,
        tf.nama_leader,
        tf.kategori
    FROM registrasi_final rf
    JOIN tim_final tf ON rf.id_tim = tf.id_tim
    ORDER BY rf.tanggal_registrasi DESC
");

// Get recent activities (last 15 activities including semifinal)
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
    UNION ALL
    SELECT 
        CONCAT('Semifinal Submission (', s.kategori, ')') as type, 
        t.nama_tim as team_name, 
        t.nama_leader as leader_name, 
        s.submitted_at, 
        LOWER(s.kategori) as category 
    FROM semifinal_submission s 
    JOIN tim_lolos t ON s.id_tim = t.id_tim
    UNION ALL
    SELECT 
        'Final Registration' as type, 
        tf.nama_tim as team_name, 
        tf.nama_leader as leader_name, 
        rf.tanggal_registrasi as submitted_at, 
        LOWER(tf.kategori) as category
    FROM registrasi_final rf
    JOIN tim_final tf ON rf.id_tim = tf.id_tim
    ORDER BY submitted_at DESC 
    LIMIT 15
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Decarbo</title>
    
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

        .stat-card.semifinal {
            background: linear-gradient(135deg, #e74c3c, #f39c12);
        }
        
        .stat-card.final {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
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

        .activity-icon.semifinal {
            background-color: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }
        
        .activity-icon.final {
            background-color: rgba(255, 193, 7, 0.15);
            color: #ffc107;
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

<div class="toast-container"></div>

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-3 col-lg-2 sidebar p-3" id="sidebar">
            <div class="text-center mb-4">
                <h4 class="mb-0">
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
                    <i class="fas fa-folder me-2"></i> Initial Submissions
                    <span class="badge bg-light text-dark ms-auto"><?php echo $totalSubmissions; ?></span>
                </a>
                <a class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#semifinal">
                    <i class="fas fa-trophy me-2"></i> Semifinal Submissions
                    <span class="badge bg-light text-dark ms-auto"><?php echo $totalSemifinalSubmissions; ?></span>
                </a>
                <a class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#reregistration">
                    <i class="fas fa-redo me-2"></i> Re-Registration
                    <span class="badge bg-light text-dark ms-auto"><?php echo $reregCount; ?></span>
                </a>
                 <a class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#finalteams">
                    <i class="fas fa-star me-2"></i> Final Teams
                    <span class="badge bg-light text-dark ms-auto"><?php echo $finalTeamCount; ?></span>
                </a>
                <a class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#finalregistrations">
                    <i class="fas fa-award me-2"></i> Final Registrations
                    <span class="badge bg-light text-dark ms-auto"><?php echo $finalRegCount; ?></span>
                </a>
                <hr class="my-3 opacity-50">
                <a class="nav-link" href="admin-logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </nav>
        </div>

        <div class="col-md-9 col-lg-10 main-content">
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
                    <div class="tab-pane fade show active" id="dashboard">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="mb-0">Dashboard Overview</h2>
                            <button class="btn btn-outline-primary" onclick="refreshDashboard()">
                                <i class="fas fa-sync-alt me-2"></i>Refresh
                            </button>
                        </div>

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
                                <div class="card stat-card semifinal">
                                    <div class="card-body text-center">
                                        <i class="fas fa-trophy fa-3x mb-3 opacity-75"></i>
                                        <div class="stat-number"><?php echo $totalSemifinalSubmissions; ?></div>
                                        <div class="stat-label">Semifinal Submissions</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card stat-card final">
                                    <div class="card-body text-center">
                                        <i class="fas fa-award fa-3x mb-3 opacity-75"></i>
                                        <div class="stat-number"><?php echo $finalRegCount; ?></div>
                                        <div class="stat-label">Final Registrations</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="quick-stats">
                            <div class="quick-stat">
                                <div class="quick-stat-number"><?php echo $bccCount; ?></div>
                                <div class="quick-stat-label">BCC Qualified</div>
                            </div>
                            <div class="quick-stat">
                                <div class="quick-stat-number"><?php echo $paperCount; ?></div>
                                <div class="quick-stat-label">Paper Qualified</div>
                            </div>
                            <div class="quick-stat">
                                <div class="quick-stat-number"><?php echo $finalTeamCount; ?></div>
                                <div class="quick-stat-label">Total Finalists</div>
                            </div>
                            <div class="quick-stat">
                                <div class="quick-stat-number"><?php echo $finalRegCount; ?></div>
                                <div class="quick-stat-label">Final Regs Submitted</div>
                            </div>
                            <div class="quick-stat">
                                <div class="quick-stat-number"><?php echo $reregCount; ?></div>
                                <div class="quick-stat-label">Re-Registrations</div>
                            </div>
                        </div>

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
                                            <div class="activity-icon <?php 
                                                if (strpos($activity['type'], 'Semifinal') !== false) {
                                                    echo 'semifinal';
                                                } elseif (strpos($activity['type'], 'Final') !== false) {
                                                    echo 'final';
                                                } else {
                                                    echo $activity['category'];
                                                }
                                            ?>">
                                                <i class="fas <?php 
                                                    if (strpos($activity['type'], 'Semifinal') !== false) {
                                                        echo 'fa-trophy';
                                                    } elseif (strpos($activity['type'], 'Final') !== false) {
                                                        echo 'fa-award';
                                                    } elseif ($activity['category'] == 'bcc') {
                                                        echo 'fa-business-time';
                                                    } else {
                                                        echo 'fa-file-alt';
                                                    }
                                                ?>"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-semibold"><?php echo htmlspecialchars($activity['team_name']); ?></div>
                                                <div class="text-muted small">
                                                    <?php echo $activity['type']; ?> by <?php echo htmlspecialchars($activity['leader_name']); ?>
                                                </div>
                                            </div>
                                            <div class="text-muted small">
                                                <?php echo date('M d, Y H:i', strtotime($activity['submitted_at'])); ?>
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
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="small">Semifinal Progress</span>
                                                <span class="small"><?php echo $totalSemifinalSubmissions; ?>/<?php echo ($verifiedBccCount + $verifiedPaperCount); ?></span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-warning" style="width: <?php echo ($verifiedBccCount + $verifiedPaperCount) > 0 ? ($totalSemifinalSubmissions / ($verifiedBccCount + $verifiedPaperCount)) * 100 : 0; ?>%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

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
                                                <th>Actions</th>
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
                                                <th>Actions</th>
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

                    <div class="tab-pane fade" id="submissions">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Initial Submissions Management</h3>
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

                    <div class="tab-pane fade" id="semifinal">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Semifinal Submissions Management</h3>
                            <button class="btn export-btn" onclick="exportToExcel('semifinal')">
                                <i class="fas fa-file-excel me-2"></i>Export to Excel
                            </button>
                        </div>

                        <div class="filter-section">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" id="semifinalSearch" placeholder="Search semifinal submissions...">
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select" id="semifinalCategoryFilter">
                                        <option value="">All Categories</option>
                                        <option value="BCC">BCC</option>
                                        <option value="Paper">Paper</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" id="semifinalStatusFilter">
                                        <option value="">All Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-end">
                                        <small class="text-muted">Total: <strong><?php echo $totalSemifinalSubmissions; ?></strong> submissions</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0" id="semifinalTable">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Team ID</th>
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
                                            // Reset pointer for semifinal submissions
                                            $semifinalSubmissions = $link->query("
                                                SELECT 
                                                    s.id,
                                                    s.id_tim,
                                                    s.file_path,
                                                    s.kategori,
                                                    s.status,
                                                    s.submitted_at,
                                                    t.nama_tim,
                                                    t.nama_leader
                                                FROM semifinal_submission s
                                                JOIN tim_lolos t ON s.id_tim = t.id_tim
                                                ORDER BY s.submitted_at DESC
                                            ");
                                            while($semifinal = $semifinalSubmissions->fetch_assoc()):
                                            ?>
                                            <tr data-category="<?php echo $semifinal['kategori']; ?>" data-status="<?php echo $semifinal['status']; ?>">
                                                <td><?php echo $semifinal['id']; ?></td>
                                                <td><?php echo $semifinal['id_tim']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $semifinal['kategori'] == 'BCC' ? 'info' : 'primary'; ?>">
                                                        <?php echo $semifinal['kategori']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($semifinal['nama_tim']); ?></div>
                                                </td>
                                                <td><?php echo htmlspecialchars($semifinal['nama_leader']); ?></td>
                                                <td>
                                                    <?php if ($semifinal['file_path']): ?>
                                                        <a href="uploads/semifinal/<?php echo $semifinal['file_path']; ?>"
                                                           class="btn btn-sm btn-outline-primary" target="_blank">
                                                            <i class="fas fa-download me-1"></i>Download
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted small">No file</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <small><?php echo date('M d, Y H:i', strtotime($semifinal['submitted_at'])); ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $semifinal['status'] == 'approved' ? 'success' : ($semifinal['status'] == 'rejected' ? 'danger' : 'warning'); ?>">
                                                        <?php echo ucfirst($semifinal['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button class="btn btn-outline-success" onclick="updateSemifinalStatus(<?php echo $semifinal['id']; ?>, 'approved')" title="Approve">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button class="btn btn-outline-danger" onclick="updateSemifinalStatus(<?php echo $semifinal['id']; ?>, 'rejected')" title="Reject">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                        <button class="btn btn-outline-warning" onclick="updateSemifinalStatus(<?php echo $semifinal['id']; ?>, 'pending')" title="Set Pending">
                                                            <i class="fas fa-clock"></i>
                                                        </button>
                                                        <button class="btn btn-outline-info" onclick="viewSemifinalDetail(<?php echo $semifinal['id']; ?>)" title="View Details">
                                                            <i class="fas fa-eye"></i>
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
                    
                    <div class="tab-pane fade" id="finalteams">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Finalist Teams Management</h3>
                            <button class="btn export-btn" onclick="exportToExcel('final_teams')">
                                <i class="fas fa-file-excel me-2"></i>Export to Excel
                            </button>
                        </div>
                        <div class="filter-section">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" id="finalTeamSearch" placeholder="Search finalist teams...">
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select" id="finalTeamCategoryFilter">
                                        <option value="">All Categories</option>
                                        <option value="BCC">BCC</option>
                                        <option value="Paper">Paper</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" id="finalTeamStatusFilter">
                                        <option value="">All Registration Status</option>
                                        <option value="verified">Verified</option>
                                        <option value="pending">Pending</option>
                                        <option value="not_registered">Not Registered</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-end">
                                        <small class="text-muted">Total: <strong><?php echo $finalTeamCount; ?></strong> teams</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0" id="finalTeamsTable">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Team Name</th>
                                                <th>Leader Name</th>
                                                <th>Category</th>
                                                <th>Qualified Date</th>
                                                <th>Final Reg Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Reset pointer for final teams
                                            $finalTeams = $link->query("
                                                SELECT 
                                                    tf.id_tim, 
                                                    tf.nama_tim, 
                                                    tf.nama_leader, 
                                                    tf.kategori, 
                                                    tf.tanggal_kualifikasi,
                                                    rf.status AS registration_status
                                                FROM tim_final tf
                                                LEFT JOIN registrasi_final rf ON tf.id_tim = rf.id_tim
                                                ORDER BY tf.tanggal_kualifikasi DESC
                                            ");
                                            while($finalTeam = $finalTeams->fetch_assoc()):
                                                $regStatus = $finalTeam['registration_status'] ?? 'not_registered';
                                            ?>
                                            <tr data-category="<?php echo $finalTeam['kategori']; ?>" data-status="<?php echo $regStatus; ?>">
                                                <td><?php echo $finalTeam['id_tim']; ?></td>
                                                <td>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($finalTeam['nama_tim']); ?></div>
                                                </td>
                                                <td><?php echo htmlspecialchars($finalTeam['nama_leader']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo strtolower($finalTeam['kategori']) == 'bcc' ? 'info' : 'primary'; ?>">
                                                        <?php echo $finalTeam['kategori']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small><?php echo date('M d, Y', strtotime($finalTeam['tanggal_kualifikasi'])); ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $regStatus == 'verified' ? 'success' : 
                                                            ($regStatus == 'pending' ? 'warning' : 'secondary'); 
                                                    ?>">
                                                        <?php echo ucfirst(str_replace('_', ' ', $regStatus)); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button class="btn btn-outline-info" onclick="viewFinalTeam(<?php echo $finalTeam['id_tim']; ?>)" title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button class="btn btn-outline-danger" onclick="removeFinalTeam(<?php echo $finalTeam['id_tim']; ?>)" title="Remove from Final">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                        <?php if ($regStatus === 'not_registered'): ?>
                                                            <button class="btn btn-outline-warning" onclick="remindTeam(<?php echo $finalTeam['id_tim']; ?>)" title="Send Reminder">
                                                                <i class="fas fa-bell"></i>
                                                            </button>
                                                        <?php endif; ?>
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
                    
                    <div class="tab-pane fade" id="finalregistrations">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">Final Registrations Monitoring</h3>
                            <button class="btn export-btn" onclick="exportToExcel('final_registrations')">
                                <i class="fas fa-file-excel me-2"></i>Export to Excel
                            </button>
                        </div>
                        <div class="filter-section">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" id="finalRegSearch" placeholder="Search final registrations...">
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select" id="finalRegCategoryFilter">
                                        <option value="">All Categories</option>
                                        <option value="BCC">BCC</option>
                                        <option value="Paper">Paper</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" id="finalRegStatusFilter">
                                        <option value="">All Status</option>
                                        <option value="verified">Verified</option>
                                        <option value="pending">Pending</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-end">
                                        <small class="text-muted">Total: <strong><?php echo $finalRegCount; ?></strong> registrations</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0" id="finalRegistrationsTable">
                                        <thead>
                                            <tr>
                                                <th>Reg. ID</th>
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
                                            $finalRegistrations = $link->query("
                                                SELECT 
                                                    rf.id_registrasi, 
                                                    rf.id_tim,
                                                    rf.bukti_pembayaran,
                                                    rf.status,
                                                    rf.tanggal_registrasi,
                                                    rf.updated_at,
                                                    rf.catatan_admin,
                                                    tf.nama_tim,
                                                    tf.nama_leader,
                                                    tf.kategori
                                                FROM registrasi_final rf
                                                JOIN tim_final tf ON rf.id_tim = tf.id_tim
                                                ORDER BY rf.tanggal_registrasi DESC
                                            ");
                                            while($finalReg = $finalRegistrations->fetch_assoc()):
                                            ?>
                                            <tr data-category="<?php echo $finalReg['kategori']; ?>" data-status="<?php echo $finalReg['status']; ?>">
                                                <td><?php echo $finalReg['id_registrasi']; ?></td>
                                                <td>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($finalReg['nama_tim']); ?></div>
                                                </td>
                                                <td><?php echo htmlspecialchars($finalReg['nama_leader']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo strtolower($finalReg['kategori']) == 'bcc' ? 'info' : 'primary'; ?>">
                                                        <?php echo $finalReg['kategori']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if (!empty($finalReg['bukti_pembayaran'])): ?>
                                                    <a href="uploads/final_registration/<?php echo $finalReg['bukti_pembayaran']; ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                                        <i class="fas fa-download me-1"></i>View Proof
                                                    </a>
                                                    <?php else: ?>
                                                    <span class="text-muted small">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <small><?php echo date('M d, Y H:i', strtotime($finalReg['tanggal_registrasi'])); ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $finalReg['status'] == 'verified' ? 'success' : 
                                                            ($finalReg['status'] == 'rejected' ? 'danger' : 'warning'); 
                                                    ?>">
                                                        <?php echo ucfirst($finalReg['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button class="btn btn-outline-info" onclick="viewFinalRegDetail(<?php echo $finalReg['id_registrasi']; ?>)" title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button class="btn btn-outline-success" onclick="updateFinalRegStatus(<?php echo $finalReg['id_registrasi']; ?>, 'verified')" title="Verify">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button class="btn btn-outline-danger" onclick="updateFinalRegStatus(<?php echo $finalReg['id_registrasi']; ?>, 'rejected')" title="Reject">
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
    
    // Semifinal filters
    setupSemifinalFilter();
    
    // Re-registration filters
    setupTableFilter('reregSearch', 'reregStatusFilter', 'reregistrationTable');
    
    // Final Teams filters
    setupFinalTeamFilter();

    // Final Registrations filters
    setupFinalRegFilter();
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

// Semifinal filter with category
function setupSemifinalFilter() {
    const searchInput = document.getElementById('semifinalSearch');
    const categoryFilter = document.getElementById('semifinalCategoryFilter');
    const statusFilter = document.getElementById('semifinalStatusFilter');
    
    [searchInput, categoryFilter, statusFilter].forEach(element => {
        if (element) {
            element.addEventListener('keyup' in element ? 'keyup' : 'change', filterSemifinal);
        }
    });
}

function filterSemifinal() {
    const searchTerm = document.getElementById('semifinalSearch')?.value.toLowerCase() || '';
    const categoryFilter = document.getElementById('semifinalCategoryFilter')?.value || '';
    const statusFilter = document.getElementById('semifinalStatusFilter')?.value || '';
    const rows = document.querySelectorAll('#semifinalTable tbody tr');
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

// Final Team filters
function setupFinalTeamFilter() {
    const searchInput = document.getElementById('finalTeamSearch');
    const categoryFilter = document.getElementById('finalTeamCategoryFilter');
    const statusFilter = document.getElementById('finalTeamStatusFilter');
    
    [searchInput, categoryFilter, statusFilter].forEach(element => {
        if (element) {
            element.addEventListener('keyup' in element ? 'keyup' : 'change', filterFinalTeams);
        }
    });
}

function filterFinalTeams() {
    const searchTerm = document.getElementById('finalTeamSearch')?.value.toLowerCase() || '';
    const categoryFilter = document.getElementById('finalTeamCategoryFilter')?.value || '';
    const statusFilter = document.getElementById('finalTeamStatusFilter')?.value || '';
    const rows = document.querySelectorAll('#finalTeamsTable tbody tr');
    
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

// Final Registration filters
function setupFinalRegFilter() {
    const searchInput = document.getElementById('finalRegSearch');
    const categoryFilter = document.getElementById('finalRegCategoryFilter');
    const statusFilter = document.getElementById('finalRegStatusFilter');
    
    [searchInput, categoryFilter, statusFilter].forEach(element => {
        if (element) {
            element.addEventListener('keyup' in element ? 'keyup' : 'change', filterFinalRegs);
        }
    });
}

function filterFinalRegs() {
    const searchTerm = document.getElementById('finalRegSearch')?.value.toLowerCase() || '';
    const categoryFilter = document.getElementById('finalRegCategoryFilter')?.value || '';
    const statusFilter = document.getElementById('finalRegStatusFilter')?.value || '';
    const rows = document.querySelectorAll('#finalRegistrationsTable tbody tr');
    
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
    // Create modal for viewing team details
    fetch(`admin-actions.php?action=view_team&category=${category}&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showTeamModal(data.team, category);
            } else {
                showToast(data.message || 'Failed to load team details', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error loading team details', 'danger');
        });
}

function showTeamModal(team, category) {
    const modalHTML = `
        <div class="modal fade" id="teamModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-users me-2"></i>Team Details - ${category.toUpperCase()}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary">Team Information</h6>
                                <table class="table table-sm">
                                    <tr><th width="40%">Team Name:</th><td>${team.team_name || 'N/A'}</td></tr>
                                    <tr><th>Institution:</th><td>${team.university || 'N/A'}</td></tr>
                                    <tr><th>Leader:</th><td>${team.leader_name || 'N/A'}</td></tr>
                                    <tr><th>Email:</th><td>${team.leader_email || 'N/A'}</td></tr>
                                    <tr><th>Phone:</th><td>${team.leader_phone || 'N/A'}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary">Team Members</h6>
                                <table class="table table-sm">
                                    <tr><th>Member 2:</th><td>${team.member2_name || 'N/A'}</td></tr>
                                    <tr><th>Member 3:</th><td>${team.member3_name || 'N/A'}</td></tr>
                                    <tr><th>Submitted:</th><td>${new Date(team.submitted_at).toLocaleString()}</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success" onclick="verifyTeam('${category}', ${team.id})">
                            <i class="fas fa-check me-1"></i>Verify Team
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('teamModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add new modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('teamModal'));
    modal.show();
}

function verifyTeam(category, id) {
    if (!confirm('Are you sure you want to verify this team?')) return;
    
    fetch('admin-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=verify_team&category=${category}&id=${id}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Team verified successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message || 'Failed to verify team', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error verifying team', 'danger');
    });
}

function deleteTeam(category, id) {
    if (!confirm('Are you sure you want to delete this team? This action cannot be undone.')) return;
    
    fetch('admin-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=delete_team&category=${category}&id=${id}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Team deleted successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message || 'Failed to delete team', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error deleting team', 'danger');
    });
}

// Submission management functions
function updateSubmissionStatus(category, id, status) {
    const statusText = status.charAt(0).toUpperCase() + status.slice(1);
    if (!confirm(`Are you sure you want to mark this submission as ${statusText}?`)) return;
    
    fetch('admin-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update_submission_status&category=${category}&id=${id}&status=${status}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(`Submission ${statusText.toLowerCase()} successfully`, 'success');
            // Update the badge in the table
            updateStatusBadge(category + '_submission_' + id, status);
        } else {
            showToast(data.message || 'Failed to update submission status', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error updating submission status', 'danger');
    });
}

// Semifinal management functions
function updateSemifinalStatus(id, status) {
    const statusText = status.charAt(0).toUpperCase() + status.slice(1);
    if (!confirm(`Are you sure you want to mark this semifinal submission as ${statusText}?`)) return;
    
    fetch('admin-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update_semifinal_status&id=${id}&status=${status}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(`Semifinal submission ${statusText.toLowerCase()} successfully`, 'success');
            // Update the badge in the table
            updateStatusBadge('semifinal_' + id, status);
        } else {
            showToast(data.message || 'Failed to update semifinal status', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error updating semifinal status', 'danger');
    });
}

function viewSemifinalDetail(id) {
    fetch(`admin-actions.php?action=view_semifinal&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSemifinalModal(data.submission);
            } else {
                showToast(data.message || 'Failed to load semifinal details', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error loading semifinal details', 'danger');
        });
}

function showSemifinalModal(submission) {
    const modalHTML = `
        <div class="modal fade" id="semifinalModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">
                            <i class="fas fa-trophy me-2"></i>Semifinal Submission Details
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr><th width="40%">Team ID:</th><td>${submission.id_tim}</td></tr>
                                    <tr><th>Team Name:</th><td>${submission.nama_tim}</td></tr>
                                    <tr><th>Leader:</th><td>${submission.nama_leader}</td></tr>
                                    <tr><th>Category:</th><td><span class="badge bg-${submission.kategori.toLowerCase() === 'bcc' ? 'info' : 'primary'}">${submission.kategori}</span></td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr><th width="40%">Status:</th><td><span class="badge bg-${submission.status === 'approved' ? 'success' : (submission.status === 'rejected' ? 'danger' : 'warning')}">${submission.status.charAt(0).toUpperCase() + submission.status.slice(1)}</span></td></tr>
                                    <tr><th>Submitted:</th><td>${new Date(submission.submitted_at).toLocaleString()}</td></tr>
                                    <tr><th>File:</th><td>
                                        ${submission.file_path ? `<a href="uploads/semifinal/${submission.file_path}" class="btn btn-sm btn-outline-primary" target="_blank"><i class="fas fa-download me-1"></i>Download</a>` : 'No file'}
                                    </td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-success" onclick="updateSemifinalStatus(${submission.id}, 'approved')">
                                <i class="fas fa-check me-1"></i>Approve
                            </button>
                            <button type="button" class="btn btn-danger" onclick="updateSemifinalStatus(${submission.id}, 'rejected')">
                                <i class="fas fa-times me-1"></i>Reject
                            </button>
                            <button type="button" class="btn btn-warning" onclick="updateSemifinalStatus(${submission.id}, 'pending')">
                                <i class="fas fa-clock me-1"></i>Pending
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('semifinalModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add new modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('semifinalModal'));
    modal.show();
}

// Re-registration management functions
function updateReregStatus(id, status) {
    const statusText = status.charAt(0).toUpperCase() + status.slice(1);
    if (!confirm(`Are you sure you want to mark this re-registration as ${statusText}?`)) return;
    
    fetch('admin-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update_rereg_status&id=${id}&status=${status}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(`Re-registration ${statusText.toLowerCase()} successfully`, 'success');
            // Update the badge in the table
            updateStatusBadge('rereg_' + id, status);
        } else {
            showToast(data.message || 'Failed to update re-registration status', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error updating re-registration status', 'danger');
    });
}

// Final team management functions
function viewFinalTeam(id) {
    fetch(`admin-actions.php?action=view_final_team&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showFinalTeamModal(data.team);
            } else {
                showToast(data.message || 'Failed to load final team details', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error loading final team details', 'danger');
        });
}

function showFinalTeamModal(team) {
    const modalHTML = `
        <div class="modal fade" id="finalTeamModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">
                            <i class="fas fa-star me-2"></i>Final Team Details
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr><th width="40%">Team ID:</th><td>${team.id_tim}</td></tr>
                                    <tr><th>Team Name:</th><td>${team.nama_tim}</td></tr>
                                    <tr><th>Leader:</th><td>${team.nama_leader}</td></tr>
                                    <tr><th>Category:</th><td><span class="badge bg-${team.kategori.toLowerCase() === 'bcc' ? 'info' : 'primary'}">${team.kategori}</span></td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr><th width="40%">Qualified:</th><td>${team.tanggal_kualifikasi ? new Date(team.tanggal_kualifikasi).toLocaleString() : 'N/A'}</td></tr>
                                    <tr><th>Registration:</th><td><span class="badge bg-${team.registration_status === 'verified' ? 'success' : (team.registration_status === 'pending' ? 'warning' : 'secondary')}">${team.registration_status === 'not_registered' ? 'Not Registered' : team.registration_status.charAt(0).toUpperCase() + team.registration_status.slice(1)}</span></td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        ${team.registration_status === 'not_registered' ?
                            `<button type="button" class="btn btn-warning" onclick="remindTeam(${team.id_tim})"><i class="fas fa-bell me-1"></i>Send Reminder</button>` :
                            ''}
                        <button type="button" class="btn btn-danger" onclick="removeFinalTeam(${team.id_tim})">
                            <i class="fas fa-trash me-1"></i>Remove from Final
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('finalTeamModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add new modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('finalTeamModal'));
    modal.show();
}

function remindTeam(id) {
    if (!confirm('Send reminder email to this team about final registration?')) return;
    
    fetch('admin-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=remind_final_team&id=${id}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Reminder sent successfully', 'success');
        } else {
            showToast(data.message || 'Failed to send reminder', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error sending reminder', 'danger');
    });
}

function removeFinalTeam(id) {
    if (!confirm('Are you sure you want to remove this team from finals? This action cannot be undone.')) return;
    
    fetch('admin-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=remove_final_team&id=${id}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Team removed from finals successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message || 'Failed to remove team from finals', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error removing team from finals', 'danger');
    });
}

// Final registration management functions
function updateFinalRegStatus(id, status) {
    const statusText = status.charAt(0).toUpperCase() + status.slice(1);
    if (!confirm(`Are you sure you want to mark this final registration as ${statusText}?`)) return;
    
    fetch('admin-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update_final_reg_status&id=${id}&status=${status}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(`Final registration ${statusText.toLowerCase()} successfully`, 'success');
            // Update the badge in the table
            updateStatusBadge('final_reg_' + id, status);
        } else {
            showToast(data.message || 'Failed to update final registration status', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error updating final registration status', 'danger');
    });
}

function addAdminNote(id) {
    const note = prompt('Enter admin note for this registration:');
    if (!note || note.trim() === '') return;
    
    fetch('admin-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add_admin_note&id=${id}&note=${encodeURIComponent(note.trim())}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Admin note added successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message || 'Failed to add admin note', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error adding admin note', 'danger');
    });
}

function viewFinalRegDetail(id) {
    fetch(`admin-actions.php?action=view_final_reg&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showFinalRegModal(data.registration);
            } else {
                showToast(data.message || 'Failed to load registration details', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error loading registration details', 'danger');
        });
}

function showFinalRegModal(registration) {
    const modalHTML = `
        <div class="modal fade" id="finalRegModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-trophy me-2"></i>Final Registration Details
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary">Team Information</h6>
                                <table class="table table-sm">
                                    <tr><th width="40%">Registration ID:</th><td>${registration.id_registrasi}</td></tr>
                                    <tr><th>Team ID:</th><td>${registration.id_tim}</td></tr>
                                    <tr><th>Team Name:</th><td>${registration.nama_tim}</td></tr>
                                    <tr><th>Leader:</th><td>${registration.nama_leader}</td></tr>
                                    <tr><th>Category:</th><td><span class="badge bg-${registration.kategori.toLowerCase() === 'bcc' ? 'info' : 'primary'}">${registration.kategori}</span></td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary">Registration Details</h6>
                                <table class="table table-sm">
                                    <tr><th width="40%">Status:</th><td><span class="badge bg-${registration.status === 'verified' ? 'success' : (registration.status === 'rejected' ? 'danger' : 'warning')}">${registration.status.charAt(0).toUpperCase() + registration.status.slice(1)}</span></td></tr>
                                    <tr><th>Submitted:</th><td>${new Date(registration.tanggal_registrasi).toLocaleString()}</td></tr>
                                    <tr><th>Updated:</th><td>${registration.updated_at ? new Date(registration.updated_at).toLocaleString() : 'N/A'}</td></tr>
                                    <tr><th>Payment:</th><td>
                                        <a href="uploads/final_registration/${registration.bukti_pembayaran}" class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="fas fa-download me-1"></i>View Payment Proof
                                        </a>
                                    </td></tr>
                                </table>
                            </div>
                        </div>
                        ${registration.catatan_admin ? `
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h6 class="fw-bold text-primary">Admin Notes</h6>
                                    <div class="alert alert-info">
                                        ${registration.catatan_admin}
                                    </div>
                                </div>
                            </div>
                        ` : ''}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-success" onclick="updateFinalRegStatus(${registration.id_registrasi}, 'verified')">
                                <i class="fas fa-check me-1"></i>Verify
                            </button>
                            <button type="button" class="btn btn-danger" onclick="updateFinalRegStatus(${registration.id_registrasi}, 'rejected')">
                                <i class="fas fa-times me-1"></i>Reject
                            </button>
                            <button type="button" class="btn btn-info" onclick="addAdminNote(${registration.id_registrasi})">
                                <i class="fas fa-sticky-note me-1"></i>Add Note
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('finalRegModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add new modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('finalRegModal'));
    modal.show();
}

// Utility function to update status badges
function updateStatusBadge(elementId, status) {
    const badgeClasses = {
        'pending': 'bg-warning',
        'approved': 'bg-success',
        'verified': 'bg-success',
        'rejected': 'bg-danger',
        'not_registered': 'bg-secondary'
    };
    
    // Find the status badge in the same row
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const badge = row.querySelector('.badge');
        if (badge && row.querySelector(`[onclick*="${elementId}"]`)) {
            badge.className = `badge ${badgeClasses[status] || 'bg-secondary'}`;
            badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
            
            // Update data attribute
            row.setAttribute('data-status', status);
        }
    });
}

// Export functions
function exportToExcel(type) {
    showToast('Preparing export...', 'info');
    
    // Create form for export
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'admin-export.php';
    form.style.display = 'none';
    
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'export_type';
    input.value = type;
    
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    setTimeout(() => {
        showToast('Export completed', 'success');
    }, 2000);
}

// Tab switching functionality
document.addEventListener('DOMContentLoaded', function() {
    // Handle tab switching
    const navLinks = document.querySelectorAll('.sidebar .nav-link[data-bs-toggle="tab"]');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Remove active class from all links
            navLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            // Update current tab
            currentTab = this.getAttribute('data-bs-target').replace('#', '');
        });
    });
});

// Loading state management
function setLoadingState(element, isLoading) {
    if (isLoading) {
        element.classList.add('loading');
        element.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
    } else {
        element.classList.remove('loading');
    }
}

// Auto-refresh functionality (optional)
let autoRefreshInterval;

function startAutoRefresh() {
    autoRefreshInterval = setInterval(() => {
        if (currentTab === 'dashboard') {
            refreshDashboard();
        }
    }, 300000); // Refresh every 5 minutes
}

function stopAutoRefresh() {
    if (autoRefreshInterval) {
        clearInterval(autoRefreshInterval);
        autoRefreshInterval = null;
    }
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl + R for refresh
    if (e.ctrlKey && e.key === 'r') {
        e.preventDefault();
        refreshDashboard();
    }
    
    // Escape to close modals
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal.show');
        modals.forEach(modal => {
            bootstrap.Modal.getInstance(modal)?.hide();
        });
    }
});

// Initialize auto-refresh on dashboard
document.addEventListener('DOMContentLoaded', function() {
    if (currentTab === 'dashboard') {
        startAutoRefresh();
    }
});

// Stop auto-refresh when leaving page
window.addEventListener('beforeunload', function() {
    stopAutoRefresh();
});

// Handle mobile sidebar
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    if (window.innerWidth <= 768 && sidebar.classList.contains('show')) {
        if (!sidebar.contains(e.target) && !e.target.closest('.btn')) {
            sidebar.classList.remove('show');
        }
    }
});

// Responsive table handling
function handleResponsiveTables() {
    const tables = document.querySelectorAll('.table-responsive table');
    tables.forEach(table => {
        if (window.innerWidth <= 768) {
            table.classList.add('table-sm');
        } else {
            table.classList.remove('table-sm');
        }
    });
}

window.addEventListener('resize', handleResponsiveTables);
document.addEventListener('DOMContentLoaded', handleResponsiveTables);

</script>

</body>
</html>