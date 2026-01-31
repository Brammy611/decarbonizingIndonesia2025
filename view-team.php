<?php
session_start();
require_once 'config/database.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit();
}

// Get category and ID from URL
$category = isset($_GET['category']) ? $_GET['category'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$team = null;
$tableName = '';
$pageTitle = 'Team Details';
$fields = [];

if ($category === 'bcc') {
    $tableName = 'bcc_regis';
    $pageTitle = 'BCC Team Details';
    $fields = [
        'id' => 'ID',
        'team_name' => 'Team Name',
        'institution' => 'Institution',
        'leader_name' => 'Leader Name',
        'leader_email' => 'Leader Email',
        'leader_phone' => 'Leader Phone Number',
        'member1_name' => 'Member 1 Name',
        'member1_gender' => 'Member 1 Gender',
        'member1_major' => 'Member 1 Major',
        'member2_name' => 'Member 2 Name',
        'member2_gender' => 'Member 2 Gender',
        'member2_major' => 'Member 2 Major',
        'status' => 'Registration Status',
        'submitted_at' => 'Registered At'
    ];
} elseif ($category === 'paper') {
    $tableName = 'paper_regis';
    $pageTitle = 'Paper Team Details';
    $fields = [
        'id' => 'ID',
        'team_name' => 'Team Name',
        'university' => 'University',
        'leader_name' => 'Leader Name',
        'leader_email' => 'Leader Email',
        'leader_phone' => 'Leader Phone Number',
        'member1_name' => 'Member 1 Name',
        'member1_gender' => 'Member 1 Gender',
        'member1_major' => 'Member 1 Major',
        'member2_name' => 'Member 2 Name',
        'member2_gender' => 'Member 2 Gender',
        'member2_major' => 'Member 2 Major',
        'status' => 'Registration Status',
        'submitted_at' => 'Registered At'
    ];
} else {
    // Redirect if category is invalid
    header('Location: admin-dashboard.php');
    exit();
}

if ($id > 0) {
    $stmt = $link->prepare("SELECT * FROM {$tableName} WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $team = $result->fetch_assoc();
    $stmt->close();
}

// Redirect if team not found
if (!$team) {
    $_SESSION['error_message'] = 'Team not found.';
    header('Location: admin-dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Decarbo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #319E80;
            --secondary-color: #88c5b1;
        }

        .sidebar {
            background-color: var(--primary-color);
            min-height: 100vh;
            color: white;
        }

        .sidebar .nav-link {
            color: white;
            padding: 15px 20px;
            margin: 5px 0;
            border-radius: 5px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .main-content {
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .badge {
            font-size: 0.9rem;
            padding: 0.5em 0.75em;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 sidebar p-3">
            <h3 class="text-center mb-4">Admin Panel</h3>
            <nav class="nav flex-column">
                <a class="nav-link" href="admin-dashboard.php" data-bs-toggle="tab" data-bs-target="#dashboard">
                    <i class="fas fa-home me-2"></i> Dashboard
                </a>
                <a class="nav-link <?php echo ($category === 'bcc' ? 'active' : ''); ?>" href="admin-dashboard.php#bcc" data-bs-toggle="tab" data-bs-target="#bcc">
                    <i class="fas fa-business-time me-2"></i> BCC Teams
                </a>
                <a class="nav-link <?php echo ($category === 'paper' ? 'active' : ''); ?>" href="admin-dashboard.php#paper" data-bs-toggle="tab" data-bs-target="#paper">
                    <i class="fas fa-file-alt me-2"></i> Paper Teams
                </a>
                <a class="nav-link" href="admin-dashboard.php#submissions" data-bs-toggle="tab" data-bs-target="#submissions">
                    <i class="fas fa-folder me-2"></i> Submissions
                </a>
                <a class="nav-link" href="admin-logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </nav>
        </div>

        <div class="col-md-9 col-lg-10 main-content p-4">
            <h2 class="mb-4"><?php echo $pageTitle; ?></h2>

            <div class="card mb-4">
                <div class="card-header">
                    Team: <?php echo htmlspecialchars($team['team_name']); ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($fields as $key => $label): ?>
                            <div class="col-md-6 mb-3">
                                <strong><?php echo $label; ?>:</strong>
                                <?php if ($key === 'proof_file' && $team[$key]): ?>
                                    <a href="uploads/<?php echo htmlspecialchars($team[$key]); ?>" target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                                        <i class="fas fa-download"></i> View File
                                    </a>
                                <?php elseif ($key === 'status'): ?>
                                    <span class="badge bg-<?php echo $team[$key] == 'verified' ? 'success' : 'warning'; ?>">
                                        <?php echo ucfirst($team[$key]); ?>
                                    </span>
                                <?php elseif ($key === 'submitted_at'): ?>
                                    <?php echo date('Y-m-d H:i', strtotime($team[$key])); ?>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($team[$key]); ?>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="admin-dashboard.php#<?php echo $category; ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                        </a>
                        <div>
                            <?php if ($team['status'] != 'verified'): ?>
                                <button class="btn btn-success me-2" onclick="verifyTeam('<?php echo $category; ?>', <?php echo $team['id']; ?>)">
                                    <i class="fas fa-check"></i> Verify Team
                                </button>
                            <?php endif; ?>
                            <button class="btn btn-danger" onclick="deleteTeam('<?php echo $category; ?>', <?php echo $team['id']; ?>)">
                                <i class="fas fa-trash"></i> Delete Team
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function verifyTeam(category, id) {
        if(confirm('Are you sure you want to verify this team?')) {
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
                if(data.success) {
                    alert('Team verified successfully!');
                    location.reload(); // Reload to update status
                } else {
                    alert('Error verifying team: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error verifying team');
            });
        }
    }

    function deleteTeam(category, id) {
        if(confirm('Are you sure you want to delete this team? This action cannot be undone.')) {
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
                if(data.success) {
                    alert('Team deleted successfully!');
                    window.location.href = `admin-dashboard.php#${category}`; // Go back to the dashboard tab
                } else {
                    alert('Error deleting team: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting team');
            });
        }
    }
</script>

</body>
</html>