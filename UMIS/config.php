<?php
// ============================================
// DATABASE CONFIGURATION FILE
// ============================================
// This file connects your PHP code to the database
// Change these values if your database settings are different

// Database connection settings
$host = "localhost";        // Usually "localhost" for XAMPP
$dbname = "uc_intramurals"; // Name of your database
$username = "root";          // Default XAMPP username
$password = "";              // Default XAMPP password (usually empty)

// Try to connect to the database
try {
    // Create a new database connection
    // PDO is a secure way to connect to databases in PHP
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set error mode to exception (so we can catch errors)
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // This tells PHP to use UTF-8 encoding (for special characters)
    $conn->exec("set names utf8");
    
    // If connection is successful, this message won't show (errors are caught below)
    
} catch(PDOException $e) {
    // If connection fails, show this error message
    die("Connection failed: " . $e->getMessage());
}

// Start a session (needed for login/logout)
// Sessions store user information while they're using the website
session_start();
?>

