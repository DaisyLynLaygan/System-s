<?php
// ============================================
// ADMIN SETUP SCRIPT
// ============================================
// Run this file ONCE to create the default admin account
// Go to: http://localhost/UMIS/setup_admin.php
// After running, DELETE this file for security!

require_once 'config.php';

$message = "";

// Check if admin already exists
$checkQuery = "SELECT userName FROM registration WHERE userName = 'admin001'";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->execute();

if ($checkStmt->rowCount() > 0) {
    $message = "Admin account already exists! Username: admin001, Password: admin123";
} else {
    // Create admin account
    $userName = 'admin001';
    $password = 'admin123';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $role = 'admin';
    
    $insertQuery = "INSERT INTO registration (userName, password, confirmPassword, role) 
                   VALUES (:userName, :password, :confirmPassword, :role)";
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bindParam(':userName', $userName);
    $insertStmt->bindParam(':password', $hashedPassword);
    $insertStmt->bindParam(':confirmPassword', $hashedPassword);
    $insertStmt->bindParam(':role', $role);
    
    if ($insertStmt->execute()) {
        $message = "✅ Admin account created successfully!<br>Username: <strong>admin001</strong><br>Password: <strong>admin123</strong><br><br>⚠️ Please DELETE this file (setup_admin.php) for security!";
    } else {
        $message = "❌ Failed to create admin account. Please check your database connection.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup - UC Intramurals</title>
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
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 500px;
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .message {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Admin Setup</h1>
        <div class="message">
            <?php echo $message; ?>
        </div>
        <a href="login.php" class="btn">Go to Login Page</a>
    </div>
</body>
</html>

