<?php
/**
 * Database Configuration File
 * This file handles database connection and PHP version compatibility check
 * Compatible with PHP 5.6 and above
 */

// Check PHP Version Compatibility
$min_php_version = '5.6.0';
$current_php_version = phpversion();

if (version_compare($current_php_version, $min_php_version, '<')) {
    die("Error: PHP version must be {$min_php_version} or higher. Current version: {$current_php_version}");
}

// Database Configuration
// Change these values according to your XAMPP setup
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP password is empty
define('DB_NAME', 'election_db');

/**
 * Database Connection Function
 * Returns database connection object
 */
function getDBConnection() {
    // Create connection
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error() . 
            "<br>Please make sure:<br>" .
            "1. MySQL is running in XAMPP<br>" .
            "2. Database 'election_db' exists<br>" .
            "3. Import Election.sql file first");
    }
    
    // Set charset to utf8 for proper character encoding
    mysqli_set_charset($conn, "utf8");
    
    return $conn;
}

/**
 * Close Database Connection
 */
function closeDBConnection($conn) {
    if ($conn) {
        mysqli_close($conn);
    }
}

// Start session if not already started
// Compatible with PHP 5.3+ (session_status() requires PHP 5.4+)
if (!isset($_SESSION)) {
    session_start();
}

// Display PHP and MySQL version info (for debugging - remove in production)
// Uncomment the line below to see version info
// echo "PHP Version: " . phpversion() . " | MySQL Version: " . mysqli_get_server_info(getDBConnection());
?>

