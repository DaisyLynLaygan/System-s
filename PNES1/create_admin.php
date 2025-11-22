<?php
/**
 * Create Admin Account Script
 * Run this file ONCE to create an admin account
 * After creating admin, you can delete this file for security
 * 
 * Usage: 
 * 1. Open in browser: http://localhost/PNES/create_admin.php
 * 2. Fill in the form and submit
 * 3. Admin account will be created
 * 4. Delete this file after use (optional but recommended)
 */
require_once 'config.php';

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $admin_name = trim($_POST['admin_name']);
    
    if (!empty($username) && !empty($password)) {
        $conn = getDBConnection();
        
        // Check if admins table exists, if not create it
        $check_table = "SHOW TABLES LIKE 'admins'";
        $table_exists = mysqli_query($conn, $check_table);
        
        if (!$table_exists || mysqli_num_rows($table_exists) == 0) {
            // Create admins table if it doesn't exist
            $create_table = "CREATE TABLE IF NOT EXISTS admins (
                adminID INT AUTO_INCREMENT PRIMARY KEY,
                adminUsername VARCHAR(50) UNIQUE NOT NULL,
                adminPassword VARCHAR(100) NOT NULL,
                adminName VARCHAR(100),
                createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
            
            if (!mysqli_query($conn, $create_table)) {
                $message = 'Error creating admins table: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        }
        
        if (empty($message)) {
            // Check if admin username already exists
            $username_escaped = mysqli_real_escape_string($conn, $username);
            $check_query = "SELECT * FROM admins WHERE adminUsername = '$username_escaped'";
            $check_result = mysqli_query($conn, $check_query);
            
            if ($check_result && mysqli_num_rows($check_result) > 0) {
                $message = 'Admin username already exists! Please choose a different username.';
                $message_type = 'error';
            } else {
                // Insert new admin
                $password_escaped = mysqli_real_escape_string($conn, $password);
                $admin_name_escaped = mysqli_real_escape_string($conn, $admin_name);
                
                $insert_query = "INSERT INTO admins (adminUsername, adminPassword, adminName) 
                                VALUES ('$username_escaped', '$password_escaped', '$admin_name_escaped')";
                
                if (mysqli_query($conn, $insert_query)) {
                    $message = 'Admin account created successfully!<br>You can now login with:<br>Username: ' . htmlspecialchars($username) . '<br>Password: ' . htmlspecialchars($password);
                    $message_type = 'success';
                } else {
                    $message = 'Error creating admin: ' . mysqli_error($conn);
                    $message_type = 'error';
                }
            }
        }
        
        closeDBConnection($conn);
    } else {
        $message = 'Please fill in all required fields!';
        $message_type = 'error';
    }
}

// Check if admins already exist
$conn = getDBConnection();
$check_table = "SHOW TABLES LIKE 'admins'";
$table_exists = mysqli_query($conn, $check_table);
$existing_admins = array();

if ($table_exists && mysqli_num_rows($table_exists) > 0) {
    $admins_query = "SELECT adminUsername, adminName, createdAt FROM admins ORDER BY createdAt";
    $admins_result = mysqli_query($conn, $admins_query);
    if ($admins_result) {
        while ($row = mysqli_fetch_assoc($admins_result)) {
            $existing_admins[] = $row;
        }
    }
}
closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin Account - Election System</title>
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
            width: 100%;
            max-width: 500px;
        }
        h1 {
            text-align: center;
            color: #667eea;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
        input[type="password"] {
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
        .existing-admins {
            margin-top: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .existing-admins h3 {
            color: #667eea;
            margin-bottom: 15px;
        }
        .admin-item {
            padding: 10px;
            background: white;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 3px solid #667eea;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #ffeaa7;
            font-size: 14px;
        }
        .links {
            text-align: center;
            margin-top: 20px;
        }
        .links a {
            color: #667eea;
            text-decoration: none;
            margin: 0 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Create Admin Account</h1>
        <p class="subtitle">Run this script once to create your admin account</p>
        
        <div class="warning">
            <strong>⚠️ Security Note:</strong> After creating your admin account, delete this file (create_admin.php) for security purposes.
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Admin Username: *</label>
                <input type="text" name="username" required placeholder="Enter username">
            </div>
            
            <div class="form-group">
                <label>Admin Password: *</label>
                <input type="password" name="password" required placeholder="Enter password">
            </div>
            
            <div class="form-group">
                <label>Admin Name (Optional):</label>
                <input type="text" name="admin_name" placeholder="Enter admin name">
            </div>
            
            <button type="submit" class="btn">Create Admin Account</button>
        </form>
        
        <?php if (!empty($existing_admins)): ?>
            <div class="existing-admins">
                <h3>Existing Admin Accounts:</h3>
                <?php foreach ($existing_admins as $admin): ?>
                    <div class="admin-item">
                        <strong>Username:</strong> <?php echo htmlspecialchars($admin['adminUsername']); ?><br>
                        <?php if ($admin['adminName']): ?>
                            <strong>Name:</strong> <?php echo htmlspecialchars($admin['adminName']); ?><br>
                        <?php endif; ?>
                        <small>Created: <?php echo date('Y-m-d H:i', strtotime($admin['createdAt'])); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <div class="links">
            <a href="index.php">Go to Login</a> | 
            <a href="check_compatibility.php">Check Compatibility</a>
        </div>
    </div>
</body>
</html>

