<?php
/**
 * UC ICT Congress Registration System - Main Menu
 * Shows different menus based on user role (Student/Admin/Public)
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
    <title>UC ICT Congress Registration System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>UC ICT Congress Registration System v2</h1>
        <h2>Welcome! Please choose an option:</h2>
        
        <div class="menu-container">
            <a href="register.php" class="menu-button" style="background-color: #4CAF50;">Student Registration</a>
            <a href="login.php" class="menu-button" style="background-color: #2196F3;">Student Login</a>
        </div>
        
        <hr style="margin: 30px 0; border: 1px solid #ddd;">
        
        <h2>Admin/Staff Access:</h2>
        <div class="menu-container">
            <a href="admin_login.php" class="menu-button" style="background-color: #dc3545;">Admin Login</a>
        </div>
        
        <div style="background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin-top: 20px; border: 1px solid #ffeaa7; font-size: 12px;">
            <strong>Note for Administrators:</strong> To create an admin account, access <code>create_admin.php</code> directly (not shown in public UI for security). After creating your admin account, delete or restrict access to <code>create_admin.php</code>.
        </div>
        
        <p style="text-align: center; margin-top: 20px; color: #666; font-size: 14px;">
            After admin login, you can access: Registration Management, Attendance, Raffle, Reports
        </p>
    </div>
</body>
</html>

