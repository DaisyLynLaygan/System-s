<?php
/**
 * Student Logout Script
 * Destroys session and redirects to login
 */
require_once 'config.php';

// Destroy student session variables
unset($_SESSION['student_logged_in']);
unset($_SESSION['student_id']);
unset($_SESSION['student_name']);
unset($_SESSION['student_campus']);

// Redirect to login page
header('Location: login.php');
exit();
?>
