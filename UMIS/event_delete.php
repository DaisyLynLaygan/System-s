<?php
// ============================================
// DELETE EVENT PAGE (DELETE)
// ============================================
// This page deletes an event from the database

require_once 'config.php';

// Check if user is logged in and is tournament manager or admin
if (!isset($_SESSION['userName']) || ($_SESSION['role'] != 'tournament manager' && $_SESSION['role'] != 'admin')) {
    header("Location: login.php");
    exit();
}

// Get event ID from URL
$eventID = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($eventID > 0) {
    try {
        // Delete event from database
        $deleteQuery = "DELETE FROM event WHERE eventID = :eventID";
        $deleteStmt = $conn->prepare($deleteQuery);
        $deleteStmt->bindParam(':eventID', $eventID);
        $deleteStmt->execute();
        
        // Redirect to event list with success message
        header("Location: event_list.php?deleted=1");
        exit();
    } catch (PDOException $e) {
        // If deletion fails (e.g., foreign key constraint), redirect with error
        header("Location: event_list.php?error=1");
        exit();
    }
} else {
    // If no ID provided, redirect to list
    header("Location: event_list.php");
    exit();
}
?>

