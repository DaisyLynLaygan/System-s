<?php
/**
 * Main Login Page
 * Handles both Admin and Voter login
 */
require_once 'config.php';

$error_message = '';

// Check if already logged in
if (isset($_SESSION['user_type'])) {
    if ($_SESSION['user_type'] == 'admin') {
        header('Location: admin_dashboard.php');
        exit();
    } else {
        header('Location: voting.php');
        exit();
    }
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $user_type = $_POST['user_type'];
    
    if (!empty($username) && !empty($password)) {
        $conn = getDBConnection();
        
        if ($user_type == 'admin') {
            // Admin login - check against database
            $username = mysqli_real_escape_string($conn, $username);
            $password = mysqli_real_escape_string($conn, $password);
            
            // Check if admins table exists
            $check_table = "SHOW TABLES LIKE 'admins'";
            $table_exists = mysqli_query($conn, $check_table);
            
            if ($table_exists && mysqli_num_rows($table_exists) > 0) {
                // Check admin credentials in database
                $query = "SELECT * FROM admins WHERE adminUsername = '$username' AND adminPassword = '$password'";
                $result = mysqli_query($conn, $query);
                
                if ($result && mysqli_num_rows($result) > 0) {
                    $admin = mysqli_fetch_assoc($result);
                    $_SESSION['user_type'] = 'admin';
                    $_SESSION['username'] = $admin['adminUsername'];
                    $_SESSION['adminName'] = $admin['adminName'];
                    header('Location: admin_dashboard.php');
                    exit();
                } else {
                    $error_message = 'Invalid admin credentials!';
                }
            } else {
                // Fallback: Check if create_admin.php was run
                // If no admins table, show helpful message
                $error_message = 'No admin accounts found! Please run create_admin.php first to create an admin account.';
            }
        } else {
            // Voter login
            $username = mysqli_real_escape_string($conn, $username);
            $password = mysqli_real_escape_string($conn, $password);
            
            $query = "SELECT * FROM voters WHERE voterID = '$username' AND voterPass = '$password'";
            $result = mysqli_query($conn, $query);
            
            if ($result && mysqli_num_rows($result) > 0) {
                $voter = mysqli_fetch_assoc($result);
                
                // Check if voter is active
                if ($voter['voterStat'] == 'Active') {
                    $_SESSION['user_type'] = 'voter';
                    $_SESSION['voterID'] = $voter['voterID'];
                    $_SESSION['voterName'] = $voter['voterFName'] . ' ' . $voter['voterLName'];
                    header('Location: voting.php');
                    exit();
                } else {
                    $error_message = 'Your account is inactive. Please contact administrator.';
                }
            } else {
                $error_message = 'Invalid voter ID or password!';
            }
        }
        
        closeDBConnection($conn);
    } else {
        $error_message = 'Please fill in all fields!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Philippine National Election System - Login</title>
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
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #fcc;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5568d3;
        }
        .info {
            margin-top: 20px;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 5px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>🇵🇭 Election System</h1>
        <p class="subtitle">Philippine National Election System</p>
        
        <?php if ($error_message): ?>
            <div class="error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Login As:</label>
                <select name="user_type" required>
                    <option value="admin">Admin</option>
                    <option value="voter">Voter</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Username/ID:</label>
                <input type="text" name="username" required>
            </div>
            
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Login</button>
        </form>
        
        <div class="info">
            <strong>How to Create Admin:</strong><br>
            1. Run <a href="create_admin.php" style="color: #667eea;">create_admin.php</a> first<br>
            2. Create your admin account<br>
            3. Then login here<br><br>
            <strong>Note:</strong> Voters are added by Admin only (no self-registration)<br>
            Admin must add voters through "Voters Management" in dashboard<br><br>
            <strong>Test Voter:</strong> V001 / pass123
        </div>
    </div>
</body>
</html>

