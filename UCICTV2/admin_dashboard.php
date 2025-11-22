<?php
/**
 * Admin Dashboard
 * Main page after admin login
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UC ICT Congress</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <p style="text-align: right; margin-bottom: 20px;">
            Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_name'] ?: $_SESSION['admin_username']); ?></strong> | 
            <a href="admin_logout.php" class="back-button">Logout</a>
        </p>
        
        <h2>Admin Functions</h2>
        <div class="menu-container">
            <a href="registration.php" class="menu-button">Manage Registrations</a>
            <a href="attendance.php" class="menu-button">Attendance</a>
            <a href="raffle.php" class="menu-button">Raffle</a>
            <a href="report_by_campus.php" class="menu-button">Report (By Campus)</a>
            <a href="report_summary.php" class="menu-button">Report (Summary)</a>
        </div>
    </div>
</body>
</html>

