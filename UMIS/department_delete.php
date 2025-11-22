<?php
// ============================================
// DELETE DEPARTMENT PAGE (DELETE)
// ============================================
// This page deletes a department from the database

require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get department ID from URL
$deptID = isset($_GET['id']) ? $_GET['id'] : 0;

if ($deptID > 0) {
    try {
        // Delete department from database
        $deleteQuery = "DELETE FROM department WHERE deptID = :deptID";
        $deleteStmt = $conn->prepare($deleteQuery);
        $deleteStmt->bindParam(':deptID', $deptID);
        $deleteStmt->execute();
        
        // Redirect to department list with success message
        header("Location: department_list.php?deleted=1");
        exit();
    } catch (PDOException $e) {
        // If deletion fails (e.g., foreign key constraint), redirect with error
        header("Location: department_list.php?error=1");
        exit();
    }
} else {
    // If no ID provided, redirect to list
    header("Location: department_list.php");
    exit();
}
?>

