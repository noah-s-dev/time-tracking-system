<?php
/**
 * Reports Page - Time Summary and Analytics
 * Time Tracking System
 */

require_once 'config.php';

// Start session and require login
startSecureSession();
requireLogin();

$database = new Database();
$db = $database->getConnection();

// Get filter parameters
$report_type = $_GET['type'] ?? 'daily';
$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-7 days'));
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$project_filter = $_GET['project'] ?? '';

// Validate dates
if (!strtotime($start_date)) $start_date = date('Y-m-d', strtotime('-7 days'));
if (!strtotime($end_date)) $end_date = date('Y-m-d');

// Ensure start_date is not after end_date
if (strtotime($start_date) > strtotime($end_date)) {
    $temp = $start_date;
    $start_date = $end_date;
    $end_date = $temp;
}

// Get all projects for filter dropdown
try {
    $stmt = $db->prepare("
        SELECT DISTINCT project_name 
        FROM time_entries 
        WHERE user_id = ? AND project_name IS NOT NULL AND project_name != ''
        ORDER BY project_name ASC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $all_projects = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $all_projects = [];
}

// Build base query with filters
$base_where = "WHERE user_id = ? AND entry_date BETWEEN ? AND ?";
$base_params = [$_SESSION['user_id'], $start_date, $end_date];

if ($project_filter) {
    $base_where .= " AND project_name = ?";
    $base_params[] = $project_filter;
}

// Get data based on report type
$report_data = [];
$total_minutes = 0;

try {
    switch ($report_type) {
        case 'daily':
            $stmt = $db->prepare("
                SELECT entry_date, 
                       SUM(duration_minutes) as total_minutes,
                       COUNT(*) as entry_count
                FROM time_entries 
                $base_where
                GROUP BY entry_date 
                ORDER BY entry_date DESC
            ");
            $stmt->execute($base_params);
            $report_data = $stmt->fetchAll();
            break;
            
        case 'weekly':
            $stmt = $db->prepare("
                SELECT YEARWEEK(entry_date, 1) as week_key,
                       MIN(entry_date) as week_start,
                       MAX(entry_date) as week_end,
                       SUM(duration_minutes) as total_minutes,
                       COUNT(*) as entry_count
                FROM time_entries 
                $base_where
                GROUP BY YEARWEEK(entry_date, 1)
                ORDER BY week_key DESC
            ");
            $stmt->execute($base_params);
            $report_data = $stmt->fetchAll();
            break;
            
        case 'project':
            $stmt = $db->prepare("
                SELECT COALESCE(project_name, 'No Project') as project_name,
                       SUM(duration_minutes) as total_minutes,
                       COUNT(*) as entry_count,
                       MIN(entry_date) as first_entry,
                       MAX(entry_date) as last_entry
                FROM time_entries 
                $base_where
                GROUP BY COALESCE(project_name, 'No Project')
                ORDER BY total_minutes DESC
            ");
            $stmt->execute($base_params);
            $report_data = $stmt->fetchAll();
            break;
    }
    
    // Calculate total minutes
    foreach ($report_data as $row) {
        $total_minutes += $row['total_minutes'];
    }
    
} catch (PDOException $e) {
    $report_data = [];
    $total_minutes = 0;
}

// Get top tasks for the period
try {
    $stmt = $db->prepare("
        SELECT task_name, 
               COUNT(*) as frequency,
               SUM(duration_minutes) as total_minutes
        FROM time_entries 
        $base_where
        GROUP BY task_name 
        ORDER BY total_minutes DESC 
        LIMIT 5
    ");
    $stmt->execute($base_params);
    $top_tasks = $stmt->fetchAll();
} catch (PDOException $e) {
    $top_tasks = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .form-control, .form-select {
            border-radius: 10px;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        .progress {
            height: 8px;
            border-radius: 10px;
        }
        .report-tabs .nav-link {
            border-radius: 25px;
            margin-right: 10px;
        }
        .report-tabs .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: transparent;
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="reports.php">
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
        <!-- Summary Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <i class="fas fa-clock fa-2x mb-2"></i>
                        <h3 class="mb-0"><?php echo formatDuration($total_minutes); ?></h3>
                        <p class="mb-0">Total Time</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-day fa-2x mb-2 text-primary"></i>
                        <h3 class="mb-0"><?php echo count($report_data); ?></h3>
                        <p class="mb-0 text-muted">
                            <?php 
                            switch($report_type) {
                                case 'daily': echo 'Days'; break;
                                case 'weekly': echo 'Weeks'; break;
                                case 'project': echo 'Projects'; break;
                            }
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-alt fa-2x mb-2 text-success"></i>
                        <h3 class="mb-0"><?php echo (strtotime($end_date) - strtotime($start_date)) / 86400 + 1; ?></h3>
                        <p class="mb-0 text-muted">Day Range</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-2x mb-2 text-warning"></i>
                        <h3 class="mb-0">
                            <?php 
                            $days = (strtotime($end_date) - strtotime($start_date)) / 86400 + 1;
                            echo $days > 0 ? formatDuration($total_minutes / $days) : '0m';
                            ?>
                        </h3>
                        <p class="mb-0 text-muted">Daily Average</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-2">
                        <label for="type" class="form-label">Report Type</label>
                        <select class="form-select" id="type" name="type">
                            <option value="daily" <?php echo $report_type == 'daily' ? 'selected' : ''; ?>>Daily</option>
                            <option value="weekly" <?php echo $report_type == 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                            <option value="project" <?php echo $report_type == 'project' ? 'selected' : ''; ?>>By Project</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="<?php echo htmlspecialchars($start_date); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="<?php echo htmlspecialchars($end_date); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="project" class="form-label">Project Filter</label>
                        <select class="form-select" id="project" name="project">
                            <option value="">All Projects</option>
                            <?php foreach ($all_projects as $project): ?>
                                <option value="<?php echo htmlspecialchars($project); ?>" 
                                        <?php echo $project_filter == $project ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($project); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary d-block">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <!-- Main Report -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>
                            <?php 
                            switch($report_type) {
                                case 'daily': echo 'Daily Time Summary'; break;
                                case 'weekly': echo 'Weekly Time Summary'; break;
                                case 'project': echo 'Project Time Summary'; break;
                            }
                            ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($report_data)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">No data found</h4>
                                <p class="text-muted">Try adjusting your date range or filters.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <?php if ($report_type == 'daily'): ?>
                                                <th>Date</th>
                                                <th>Entries</th>
                                                <th>Total Time</th>
                                                <th>Progress</th>
                                            <?php elseif ($report_type == 'weekly'): ?>
                                                <th>Week</th>
                                                <th>Entries</th>
                                                <th>Total Time</th>
                                                <th>Progress</th>
                                            <?php else: ?>
                                                <th>Project</th>
                                                <th>Entries</th>
                                                <th>Total Time</th>
                                                <th>Date Range</th>
                                                <th>Progress</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($report_data as $row): ?>
                                            <tr>
                                                <?php if ($report_type == 'daily'): ?>
                                                    <td>
                                                        <strong><?php echo date('M j, Y', strtotime($row['entry_date'])); ?></strong><br>
                                                        <small class="text-muted"><?php echo date('l', strtotime($row['entry_date'])); ?></small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo $row['entry_count']; ?></span>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo formatDuration($row['total_minutes']); ?></strong>
                                                    </td>
                                                    <td>
                                                        <div class="progress">
                                                            <div class="progress-bar" style="width: <?php echo ($row['total_minutes'] / max(1, $total_minutes)) * 100; ?>%"></div>
                                                        </div>
                                                    </td>
                                                <?php elseif ($report_type == 'weekly'): ?>
                                                    <td>
                                                        <strong><?php echo date('M j', strtotime($row['week_start'])); ?> - <?php echo date('M j, Y', strtotime($row['week_end'])); ?></strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo $row['entry_count']; ?></span>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo formatDuration($row['total_minutes']); ?></strong>
                                                    </td>
                                                    <td>
                                                        <div class="progress">
                                                            <div class="progress-bar" style="width: <?php echo ($row['total_minutes'] / max(1, $total_minutes)) * 100; ?>%"></div>
                                                        </div>
                                                    </td>
                                                <?php else: ?>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($row['project_name']); ?></strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo $row['entry_count']; ?></span>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo formatDuration($row['total_minutes']); ?></strong>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">
                                                            <?php echo date('M j', strtotime($row['first_entry'])); ?> - 
                                                            <?php echo date('M j, Y', strtotime($row['last_entry'])); ?>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <div class="progress">
                                                            <div class="progress-bar" style="width: <?php echo ($row['total_minutes'] / max(1, $total_minutes)) * 100; ?>%"></div>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Top Tasks Sidebar -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-tasks me-2"></i>
                            Top Tasks
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php if (empty($top_tasks)): ?>
                            <p class="text-muted text-center">No tasks found</p>
                        <?php else: ?>
                            <?php foreach ($top_tasks as $task): ?>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($task['task_name']); ?></div>
                                        <small class="text-muted"><?php echo $task['frequency']; ?> entries</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-primary"><?php echo formatDuration($task['total_minutes']); ?></div>
                                    </div>
                                </div>
                                <div class="progress mb-3" style="height: 4px;">
                                    <div class="progress-bar" style="width: <?php echo ($task['total_minutes'] / max(1, $total_minutes)) * 100; ?>%"></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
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
</body>
</html>

