<?php
/**
 * Admin Dashboard
 * Main navigation page for admin functions
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Election System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .header {
            background: #667eea;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            font-size: 24px;
        }
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .menu-card h2 {
            color: #667eea;
            margin-bottom: 15px;
        }
        .menu-card p {
            color: #666;
            margin-bottom: 20px;
        }
        .menu-btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .menu-btn:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🇵🇭 Admin Dashboard - Election System</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    
    <div class="container">
        <div class="menu-grid">
            <div class="menu-card">
                <h2>📋 Positions Management</h2>
                <p>Add, update, and deactivate election positions</p>
                <a href="positions.php" class="menu-btn">Manage Positions</a>
            </div>
            
            <div class="menu-card">
                <h2>👤 Candidates Management</h2>
                <p>Add, update, and deactivate candidates</p>
                <a href="candidates.php" class="menu-btn">Manage Candidates</a>
            </div>
            
            <div class="menu-card">
                <h2>🗳️ Voters Management</h2>
                <p>Add, update, and deactivate voters</p>
                <a href="voters.php" class="menu-btn">Manage Voters</a>
            </div>
            
            <div class="menu-card">
                <h2>📊 Election Results</h2>
                <p>View total votes and percentages per candidate</p>
                <a href="results.php" class="menu-btn">View Results</a>
            </div>
            
            <div class="menu-card">
                <h2>🏆 Election Winners</h2>
                <p>View winners per position with vote counts</p>
                <a href="winners.php" class="menu-btn">View Winners</a>
            </div>
        </div>
    </div>
</body>
</html>

