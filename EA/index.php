<?php
// Index/Menu Page - Main Navigation
// This is the starting point of the Employee Attendance System

// Include database connection
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Attendance Recording System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .menu-list {
            list-style: none;
        }
        .menu-list li {
            margin: 15px 0;
        }
        .menu-list a {
            display: block;
            padding: 15px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            font-size: 18px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .menu-list a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Employee Attendance Recording System</h1>
        <h2 style="text-align: center; margin-bottom: 30px; color: #666;">Choose your Transaction:</h2>
        <ul class="menu-list">
            <li><a href="departments.php">Departments Management</a></li>
            <li><a href="employees.php">Employees Management</a></li>
            <li><a href="attendance.php">Attendance Recording</a></li>
            <li><a href="monitoring_employee.php">Attendance Monitoring (By Employee)</a></li>
            <li><a href="monitoring_date.php">Attendance Monitoring (Date Range)</a></li>
        </ul>
    </div>
</body>
</html>

