<?php
/**
 * Delete Time Entry Script
 * Time Tracking System
 */

require_once 'config.php';

// Start session and require login
startSecureSession();
requireLogin();

$database = new Database();
$db = $database->getConnection();

$entry_id = $_GET['id'] ?? 0;

// Verify the entry exists and belongs to the current user
try {
    $stmt = $db->prepare("
        SELECT id, entry_date, task_name 
        FROM time_entries 
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$entry_id, $_SESSION['user_id']]);
    $entry = $stmt->fetch();
    
    if (!$entry) {
        // Entry not found or doesn't belong to user
        header('Location: dashboard.php');
        exit();
    }
    
    // Delete the entry
    $stmt = $db->prepare("DELETE FROM time_entries WHERE id = ? AND user_id = ?");
    $stmt->execute([$entry_id, $_SESSION['user_id']]);
    
    // Redirect back to dashboard with the entry date
    header('Location: dashboard.php?date=' . urlencode($entry['entry_date']) . '&deleted=1');
    exit();
    
} catch (PDOException $e) {
    // Error occurred, redirect to dashboard
    header('Location: dashboard.php');
    exit();
}
?>

