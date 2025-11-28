<?php
/**
 * Dashboard - Main Time Tracking Interface
 * Time Tracking System
 */

require_once 'config.php';

// Start session and require login
startSecureSession();
requireLogin();

$database = new Database();
$db = $database->getConnection();

// Get current date for default filter
$current_date = date('Y-m-d');
$filter_date = $_GET['date'] ?? $current_date;

// Get time entries for the selected date
try {
    $stmt = $db->prepare("
        SELECT id, task_name, project_name, entry_date, start_time, end_time, 
               duration_minutes, notes, created_at
        FROM time_entries 
        WHERE user_id = ? AND entry_date = ?
        ORDER BY start_time ASC
    ");
    $stmt->execute([$_SESSION['user_id'], $filter_date]);
    $time_entries = $stmt->fetchAll();
    
    // Calculate total time for the day
    $total_minutes = 0;
    foreach ($time_entries as $entry) {
        $total_minutes += $entry['duration_minutes'];
    }
    
} catch (PDOException $e) {
    $time_entries = [];
    $total_minutes = 0;
}

// Get recent projects for quick selection
try {
    $stmt = $db->prepare("
        SELECT DISTINCT project_name 
        FROM time_entries 
        WHERE user_id = ? AND project_name IS NOT NULL AND project_name != ''
        ORDER BY MAX(created_at) DESC 
        LIMIT 10
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $recent_projects = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $recent_projects = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .card-header {
            background: white;
            border-bottom: 2px solid #f8f9fa;
            border-radius: 15px 15px 0 0 !important;
            padding: 1.5rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .time-entry-card {
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
        }
        .time-entry-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .form-control {
            border-radius: 10px;
        }
        .badge {
            border-radius: 20px;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-clock me-2"></i>
                <?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">
                            <i class="fas fa-chart-bar me-1"></i>Reports
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>
                            <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_GET['deleted']) && $_GET['deleted'] == '1'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                Time entry deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Stats Row -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <i class="fas fa-clock fa-2x mb-2"></i>
                        <h3 class="mb-0"><?php echo formatDuration($total_minutes); ?></h3>
                        <p class="mb-0">Today's Total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-day fa-2x mb-2 text-primary"></i>
                        <h3 class="mb-0"><?php echo count($time_entries); ?></h3>
                        <p class="mb-0 text-muted">Entries Today</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-project-diagram fa-2x mb-2 text-success"></i>
                        <h3 class="mb-0"><?php echo count($recent_projects); ?></h3>
                        <p class="mb-0 text-muted">Active Projects</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Filter and Add Entry -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" class="d-flex align-items-center">
                            <label for="date" class="form-label me-3 mb-0">
                                <i class="fas fa-calendar me-1"></i>Date:
                            </label>
                            <input type="date" class="form-control me-2" id="date" name="date" 
                                   value="<?php echo htmlspecialchars($filter_date); ?>" 
                                   onchange="this.form.submit()">
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-end">
                        <a href="add_entry.php?date=<?php echo urlencode($filter_date); ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Time Entry
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Time Entries -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>
                    Time Entries for <?php echo date('F j, Y', strtotime($filter_date)); ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($time_entries)): ?>
                    <div class="empty-state">
                        <i class="fas fa-clock"></i>
                        <h4>No time entries for this date</h4>
                        <p>Start tracking your time by adding your first entry!</p>
                        <a href="add_entry.php?date=<?php echo urlencode($filter_date); ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add First Entry
                        </a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($time_entries as $entry): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card time-entry-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">
                                                <?php echo htmlspecialchars($entry['task_name']); ?>
                                            </h6>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                        type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="edit_entry.php?id=<?php echo $entry['id']; ?>">
                                                            <i class="fas fa-edit me-2"></i>Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-danger" 
                                                           href="delete_entry.php?id=<?php echo $entry['id']; ?>"
                                                           onclick="return confirm('Are you sure you want to delete this entry?')">
                                                            <i class="fas fa-trash me-2"></i>Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        
                                        <?php if ($entry['project_name']): ?>
                                            <p class="text-muted mb-2">
                                                <i class="fas fa-folder me-1"></i>
                                                <?php echo htmlspecialchars($entry['project_name']); ?>
                                            </p>
                                        <?php endif; ?>
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-primary">
                                                <?php echo date('g:i A', strtotime($entry['start_time'])); ?> - 
                                                <?php echo date('g:i A', strtotime($entry['end_time'])); ?>
                                            </span>
                                            <span class="badge bg-success">
                                                <?php echo formatDuration($entry['duration_minutes']); ?>
                                            </span>
                                        </div>
                                        
                                        <?php if ($entry['notes']): ?>
                                            <p class="card-text small text-muted mb-0">
                                                <i class="fas fa-sticky-note me-1"></i>
                                                <?php echo htmlspecialchars($entry['notes']); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Enhanced Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="row">
                    <div class="col-md-4">
                        <h5 class="text-gradient mb-3">Time Tracking System</h5>
                        <p class="text-muted">Efficiently track and manage your time with our comprehensive time tracking solution.</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="mb-3">Quick Links</h6>
                        <ul class="list-unstyled">
                            <li><a href="dashboard.php" class="text-muted text-decoration-none">Dashboard</a></li>
                            <li><a href="add_entry.php" class="text-muted text-decoration-none">Add Entry</a></li>
                            <li><a href="reports.php" class="text-muted text-decoration-none">Reports</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6 class="mb-3">Features</h6>
                        <ul class="list-unstyled">
                            <li class="text-muted">Time Tracking</li>
                            <li class="text-muted">Project Management</li>
                            <li class="text-muted">Detailed Reports</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-copyright">
                <div class="text-center my-2">
                    <div>
                        <span>© 2025 . </span>
                        <span class="text-muted">Developed by </span>
                        <a href="https://rivertheme.com" class="fw-semibold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="style.css" rel="stylesheet">
</body>
</html>

