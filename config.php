<?php
/**
 * Database Configuration for Time Tracking System
 * 
 * This file contains database connection settings and other configuration options.
 * Make sure to update these settings according to your environment.
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'time_tracker');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('APP_NAME', 'Time Tracking System');
define('APP_VERSION', '1.0.0');
define('TIMEZONE', 'America/New_York');

// Security configuration
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('PASSWORD_MIN_LENGTH', 6);

// Set timezone
date_default_timezone_set(TIMEZONE);

/**
 * Database Connection Class
 */
class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $charset = DB_CHARSET;
    public $conn;

    /**
     * Get database connection
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
}

/**
 * Start session with security settings
 */
function startSecureSession() {
    // Get base path for session cookie
    $base_path = getBasePath();
    $cookie_path = $base_path ? $base_path . '/' : '/';
    
    // Set session cookie parameters for security
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path' => $cookie_path,
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    // Regenerate session ID periodically for security
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } else if (time() - $_SESSION['created'] > 1800) { // 30 minutes
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Redirect to login page if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Validate email format
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Hash password securely
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password against hash
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Format time duration in hours and minutes
 */
function formatDuration($minutes) {
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    
    if ($hours > 0) {
        return $hours . 'h ' . $mins . 'm';
    } else {
        return $mins . 'm';
    }
}

/**
 * Calculate duration between two times
 */
function calculateDuration($start_time, $end_time) {
    $start = new DateTime($start_time);
    $end = new DateTime($end_time);
    $interval = $start->diff($end);
    
    return ($interval->h * 60) + $interval->i;
}

/**
 * Get base URL of the application
 * Automatically detects the project directory path
 */
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Get the script directory (project folder)
    $script_dir = dirname($_SERVER['SCRIPT_NAME']);
    
    // If script is in root, return just protocol and host
    if ($script_dir === '/' || $script_dir === '\\') {
        return $protocol . '://' . $host;
    }
    
    // Return protocol, host, and project directory
    return $protocol . '://' . $host . $script_dir;
}

/**
 * Get base path (directory path) of the application
 */
function getBasePath() {
    $script_dir = dirname($_SERVER['SCRIPT_NAME']);
    
    // If script is in root, return empty string
    if ($script_dir === '/' || $script_dir === '\\') {
        return '';
    }
    
    return rtrim($script_dir, '/\\');
}
?>

