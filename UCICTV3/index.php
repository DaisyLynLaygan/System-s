<?php
/**
 * Main Entry Point - UC ICT Congress v3
 * Role-based redirection
 */
require_once 'config.php';

// Check if student is logged in
$studentLoggedIn = isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true;

// Check if admin is logged in
$adminLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Redirect if already logged in
if ($studentLoggedIn) {
    header('Location: student_dashboard.php');
    exit();
}

if ($adminLoggedIn) {
    header('Location: admin_dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UC ICT Congress Registration System v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>UC ICT Congress Registration System v3</h1>
        <p style="text-align: center; color: #666; margin-bottom: 30px;">
            Simple registration with student login (no approval system)
        </p>
        
        <h2>Student Options:</h2>
        <div class="menu-container">
            <a href="register.php" class="menu-button">📝 Register as Student</a>
            <a href="login.php" class="menu-button">🔐 Student Login</a>
        </div>
        
        <h2 style="margin-top: 40px;">Admin Options:</h2>
        <div class="menu-container">
            <a href="admin_login.php" class="menu-button" style="background-color: #667eea;">👤 Admin Login</a>
        </div>
        
        <div style="background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin-top: 30px; border: 1px solid #ffeaa7; font-size: 12px;">
            <strong>Note for Administrators:</strong> To create an admin account, access <code>create_admin.php</code> directly (not shown in public UI for security). After creating your admin account, delete or restrict access to <code>create_admin.php</code>.
        </div>
    </div>
</body>
</html>
