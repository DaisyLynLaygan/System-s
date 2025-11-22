<?php
// Database Configuration File
// This file connects to the MySQL database

// Database connection settings
$host = "localhost";        // Database server (usually localhost for XAMPP)
$username = "root";         // Default XAMPP MySQL username
$password = "";             // Default XAMPP MySQL password (empty)
$database = "Attendance";   // Database name

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8 for proper character encoding
mysqli_set_charset($conn, "utf8");

?>

