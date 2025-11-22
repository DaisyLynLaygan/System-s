<?php
/**
 * Admin Logout Script
 * Destroys admin session and redirects to login
 */
require_once 'config.php';

// Destroy admin session variables
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_name']);

// Redirect to admin login page
header('Location: admin_login.php');
exit();
?>

