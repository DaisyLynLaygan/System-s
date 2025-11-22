<?php
/**
 * Database Configuration
 * Simple connection file for Clinic Consultations Logging System
 */
$host = 'localhost';
$dbname = 'Clinic';
$username = 'root';
$password = '';

// Create connection using mysqli (simple and beginner-friendly)
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

