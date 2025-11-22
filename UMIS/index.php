<?php
// ============================================
// MAIN MENU / HOME PAGE
// ============================================
// This is the first page users see
// It shows a menu with links to different parts of the system

// Include the database connection
require_once 'config.php';

// Check if user is logged in
// If not logged in, redirect to login page
if (!isset($_SESSION['userName'])) {
    header("Location: login.php");
    exit();
}

// Get the logged-in user's information
$userName = $_SESSION['userName'];
$userRole = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UC Main Intramurals System - Menu</title>
    <style>
        /* Simple CSS styling for a clean look */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 10px;
        }
        
        .welcome {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .menu-item {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        
        .menu-item:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
            transform: translateY(-5px);
        }
        
        .menu-item h3 {
            margin-bottom: 10px;
        }
        
        .logout {
            text-align: center;
            margin-top: 30px;
        }
        
        .logout a {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        
        .logout a:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏆 UC Main Intramurals System</h1>
        <p class="welcome">Welcome, <?php echo htmlspecialchars($userName); ?>! (<?php echo htmlspecialchars($userRole); ?>)</p>
        
        <div class="menu-grid">
            <!-- Admin Menu Items -->
            <?php if ($userRole == 'admin'): ?>
            <a href="department_list.php" class="menu-item">
                <h3>📁 Department Management</h3>
                <p>Create and manage departments</p>
            </a>
            <a href="event_list.php" class="menu-item">
                <h3>🎯 Event Management</h3>
                <p>Create and manage events</p>
            </a>
            <a href="schedule_list.php" class="menu-item">
                <h3>📅 Schedule Management</h3>
                <p>Create and manage schedules</p>
            </a>
            <a href="athlete_list.php" class="menu-item">
                <h3>🏃 Athlete Profiles</h3>
                <p>View and approve athlete profiles</p>
            </a>
            <a href="search_report.php" class="menu-item">
                <h3>📊 Reports</h3>
                <p>View participant reports</p>
            </a>
            <?php endif; ?>
            
            <!-- Tournament Manager Menu Items -->
            <?php if ($userRole == 'tournament manager'): ?>
            <a href="event_list.php" class="menu-item">
                <h3>🎯 Event Management</h3>
                <p>Create and manage events</p>
            </a>
            <?php endif; ?>
            
            <!-- Coach Menu Items -->
            <?php if ($userRole == 'coach'): ?>
            <a href="coach_edit.php" class="menu-item">
                <h3>👨‍🏫 My Coach Profile</h3>
                <p>Create or update your profile</p>
            </a>
            <a href="athlete_list.php" class="menu-item">
                <h3>🏃 My Athletes</h3>
                <p>View and approve athletes</p>
            </a>
            <?php endif; ?>
            
            <!-- Dean Menu Items -->
            <?php if ($userRole == 'dean'): ?>
            <a href="dean_edit.php" class="menu-item">
                <h3>🎓 My Dean Profile</h3>
                <p>Create or update your profile</p>
            </a>
            <a href="athlete_list.php" class="menu-item">
                <h3>🏃 My Athletes</h3>
                <p>View and approve athletes</p>
            </a>
            <a href="search_report.php" class="menu-item">
                <h3>🔍 Search & Report</h3>
                <p>Search athletes/coaches and view reports</p>
            </a>
            <?php endif; ?>
            
            <!-- Athlete Menu Items -->
            <?php if ($userRole == 'athlete'): ?>
            <a href="athlete_profile.php" class="menu-item">
                <h3>🏃 My Athlete Profile</h3>
                <p>Fill-up and submit your profile</p>
            </a>
            <?php endif; ?>
            
            <!-- Common Menu Items (for all users) -->
            <a href="department_list.php" class="menu-item">
                <h3>👁️ View Departments</h3>
                <p>See all departments</p>
            </a>
            <a href="event_list.php" class="menu-item">
                <h3>👁️ View Events</h3>
                <p>See all events</p>
            </a>
            <?php if ($userRole != 'athlete'): ?>
            <a href="coach_list.php" class="menu-item">
                <h3>👨‍🏫 View Coaches</h3>
                <p>See all coaches</p>
            </a>
            <a href="dean_list.php" class="menu-item">
                <h3>🎓 View Deans</h3>
                <p>See all deans</p>
            </a>
            <?php endif; ?>
            <?php if (in_array($userRole, ['coach', 'dean', 'admin'])): ?>
            <a href="schedule_list.php" class="menu-item">
                <h3>📅 View Schedule</h3>
                <p>See event schedules</p>
            </a>
            <?php endif; ?>
        </div>
        
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>

