<?php
/**
 * Edit Time Entry Page
 * Time Tracking System
 */

require_once 'config.php';

// Start session and require login
startSecureSession();
requireLogin();

$database = new Database();
$db = $database->getConnection();

$errors = [];
$success = '';
$entry_id = $_GET['id'] ?? 0;

// Get the time entry to edit
try {
    $stmt = $db->prepare("
        SELECT id, task_name, project_name, entry_date, start_time, end_time, notes
        FROM time_entries 
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$entry_id, $_SESSION['user_id']]);
    $entry = $stmt->fetch();
    
    if (!$entry) {
        header('Location: dashboard.php');
        exit();
    }
} catch (PDOException $e) {
    header('Location: dashboard.php');
    exit();
}

// Get recent projects for dropdown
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

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task_name = sanitizeInput($_POST['task_name'] ?? '');
    $project_name = sanitizeInput($_POST['project_name'] ?? '');
    $entry_date = sanitizeInput($_POST['entry_date'] ?? '');
    $start_time = sanitizeInput($_POST['start_time'] ?? '');
    $end_time = sanitizeInput($_POST['end_time'] ?? '');
    $notes = sanitizeInput($_POST['notes'] ?? '');
    
    // Validation
    if (empty($task_name)) {
        $errors[] = 'Task name is required';
    }
    
    if (empty($entry_date)) {
        $errors[] = 'Date is required';
    } elseif (!strtotime($entry_date)) {
        $errors[] = 'Invalid date format';
    }
    
    if (empty($start_time)) {
        $errors[] = 'Start time is required';
    }
    
    if (empty($end_time)) {
        $errors[] = 'End time is required';
    }
    
    // Validate time logic
    if (!empty($start_time) && !empty($end_time)) {
        $start = new DateTime($start_time);
        $end = new DateTime($end_time);
        
        if ($end <= $start) {
            $errors[] = 'End time must be after start time';
        }
        
        // Check for overlapping entries (excluding current entry)
        try {
            $stmt = $db->prepare("
                SELECT id FROM time_entries 
                WHERE user_id = ? AND entry_date = ? AND id != ?
                AND ((start_time <= ? AND end_time > ?) OR (start_time < ? AND end_time >= ?))
            ");
            $stmt->execute([
                $_SESSION['user_id'], 
                $entry_date,
                $entry_id,
                $start_time, $start_time,
                $end_time, $end_time
            ]);
            
            if ($stmt->rowCount() > 0) {
                $errors[] = 'This time slot overlaps with an existing entry';
            }
        } catch (PDOException $e) {
            $errors[] = 'Error checking for overlapping entries';
        }
    }
    
    // Update entry if no errors
    if (empty($errors)) {
        try {
            $stmt = $db->prepare("
                UPDATE time_entries 
                SET task_name = ?, project_name = ?, entry_date = ?, start_time = ?, end_time = ?, notes = ?
                WHERE id = ? AND user_id = ?
            ");
            $stmt->execute([
                $task_name,
                $project_name ?: null,
                $entry_date,
                $start_time,
                $end_time,
                $notes ?: null,
                $entry_id,
                $_SESSION['user_id']
            ]);
            
            $success = 'Time entry updated successfully!';
            
            // Update the entry array with new values
            $entry['task_name'] = $task_name;
            $entry['project_name'] = $project_name;
            $entry['entry_date'] = $entry_date;
            $entry['start_time'] = $start_time;
            $entry['end_time'] = $end_time;
            $entry['notes'] = $notes;
            
        } catch (PDOException $e) {
            $errors[] = 'Failed to update time entry. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Time Entry - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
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
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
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
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .alert {
            border-radius: 10px;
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Edit Time Entry
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($success); ?>
                                <div class="mt-2">
                                    <a href="dashboard.php?date=<?php echo urlencode($entry['entry_date']); ?>" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label for="task_name" class="form-label">
                                        <i class="fas fa-tasks me-1"></i>Task Name *
                                    </label>
                                    <input type="text" class="form-control" id="task_name" name="task_name" 
                                           value="<?php echo htmlspecialchars($entry['task_name']); ?>" 
                                           placeholder="e.g., Database Design, Code Review, Meeting" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="entry_date" class="form-label">
                                        <i class="fas fa-calendar me-1"></i>Date *
                                    </label>
                                    <input type="date" class="form-control" id="entry_date" name="entry_date" 
                                           value="<?php echo htmlspecialchars($entry['entry_date']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="project_name" class="form-label">
                                    <i class="fas fa-folder me-1"></i>Project Name
                                </label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="project_name" name="project_name" 
                                           value="<?php echo htmlspecialchars($entry['project_name'] ?? ''); ?>" 
                                           placeholder="e.g., Client Project A, Internal Tool" list="recent_projects">
                                    <datalist id="recent_projects">
                                        <?php foreach ($recent_projects as $project): ?>
                                            <option value="<?php echo htmlspecialchars($project); ?>">
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>
                                <div class="form-text">Optional - Leave blank if not applicable</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_time" class="form-label">
                                        <i class="fas fa-play me-1"></i>Start Time *
                                    </label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" 
                                           value="<?php echo htmlspecialchars($entry['start_time']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="end_time" class="form-label">
                                        <i class="fas fa-stop me-1"></i>End Time *
                                    </label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" 
                                           value="<?php echo htmlspecialchars($entry['end_time']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="notes" class="form-label">
                                    <i class="fas fa-sticky-note me-1"></i>Notes
                                </label>
                                <textarea class="form-control" id="notes" name="notes" rows="3" 
                                          placeholder="Optional notes about this time entry..."><?php echo htmlspecialchars($entry['notes'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php?date=<?php echo urlencode($entry['entry_date']); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Time Entry
                                </button>
                            </div>
                        </form>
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
    
    <script>
        // Auto-calculate duration and show preview
        document.getElementById('start_time').addEventListener('change', updateDuration);
        document.getElementById('end_time').addEventListener('change', updateDuration);
        
        function updateDuration() {
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;
            
            if (startTime && endTime) {
                const start = new Date('2000-01-01 ' + startTime);
                const end = new Date('2000-01-01 ' + endTime);
                
                if (end > start) {
                    const diffMs = end - start;
                    const diffMins = Math.floor(diffMs / 60000);
                    const hours = Math.floor(diffMins / 60);
                    const minutes = diffMins % 60;
                    
                    let durationText = '';
                    if (hours > 0) {
                        durationText = hours + 'h ' + minutes + 'm';
                    } else {
                        durationText = minutes + 'm';
                    }
                    
                    // Show duration preview
                    let preview = document.getElementById('duration-preview');
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.id = 'duration-preview';
                        preview.className = 'alert alert-info mt-2';
                        document.getElementById('end_time').parentNode.appendChild(preview);
                    }
                    preview.innerHTML = '<i class="fas fa-clock me-1"></i>Duration: <strong>' + durationText + '</strong>';
                }
            }
        }
        
        // Initialize duration display
        updateDuration();
    </script>
</body>
</html>

