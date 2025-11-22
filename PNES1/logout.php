<?php
/**
 * Logout Script
 * Destroys session and redirects to login page
 */
require_once 'config.php';

// Destroy session
session_destroy();

// Redirect to login page
header('Location: index.php');
exit();
?>

