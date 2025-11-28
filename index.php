<?php
/**
 * Main Entry Point
 * Time Tracking System
 */

require_once 'config.php';

// Start session
startSecureSession();

// Redirect based on login status
if (isLoggedIn()) {
    // User is logged in, redirect to dashboard
    header('Location: dashboard.php');
} else {
    // User is not logged in, redirect to login page
    header('Location: login.php');
}

exit();
?>

