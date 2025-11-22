<?php
// ============================================
// LOGOUT PAGE
// ============================================
// This page logs out the user and destroys the session

require_once 'config.php';

// Destroy the session (log out the user)
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>

