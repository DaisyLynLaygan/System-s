<?php
/**
 * Create Admin Account Script
 * Run this file ONCE to create an admin account
 * After creating admin, you can delete this file for security
 */
require_once 'config.php';

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $admin_name = trim($_POST['admin_name']);
    
    if (!empty($username) && !empty($password)) {
        try {
            // Check if admins table exists, if not create it
            $checkTable = $conn->query("SHOW TABLES LIKE 'admins'");
            if ($checkTable->rowCount() == 0) {
                // Create admins table
                $createTable = "CREATE TABLE IF NOT EXISTS admins (
                    adminID INT AUTO_INCREMENT PRIMARY KEY,
                    adminUsername VARCHAR(50) UNIQUE NOT NULL,
                    adminPassword VARCHAR(100) NOT NULL,
                    adminName VARCHAR(100),
                    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
                $conn->exec($createTable);
            }
            
            // Check if admin username already exists
            $checkStmt = $conn->prepare("SELECT * FROM admins WHERE adminUsername = ?");
            $checkStmt->execute([$username]);
            
            if ($checkStmt->fetch()) {
                $message = "Admin username already exists! Please choose a different username.";
                $messageType = "error";
            } else {
                // Insert new admin
                $stmt = $conn->prepare("INSERT INTO admins (adminUsername, adminPassword, adminName) VALUES (?, ?, ?)");
                $stmt->execute([$username, $password, $admin_name]);
                
                $message = "Admin account created successfully!<br><br>You can now login with:<br><strong>Username:</strong> " . htmlspecialchars($username) . "<br><strong>Password:</strong> " . htmlspecialchars($password);
                $messageType = "success";
            }
        } catch(PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $messageType = "error";
        }
    } else {
        $message = "Please fill in all required fields!";
        $messageType = "error";
    }
}

// Get existing admins
$existingAdmins = [];
try {
    $checkTable = $conn->query("SHOW TABLES LIKE 'admins'");
    if ($checkTable->rowCount() > 0) {
        $stmt = $conn->query("SELECT adminUsername, adminName, createdAt FROM admins ORDER BY createdAt");
        $existingAdmins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch(PDOException $e) {
    // Table doesn't exist yet, that's okay
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin Account - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Create Admin Account</h1>
        <p style="text-align: center; margin-bottom: 20px;">
            <a href="index.php" class="back-button">← Back to Home</a> | 
            <a href="admin_login.php" class="back-button">Admin Login</a>
        </p>
        
        <div style="background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #ffeaa7;">
            <strong>⚠️ Security Note:</strong> This page is not linked in the public UI for security. After creating your admin account, <strong>delete this file (create_admin.php)</strong> or restrict access to it for security purposes.
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div style="max-width: 500px; margin: 0 auto;">
            <form method="POST" action="create_admin.php">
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
                
                <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 18px; padding: 15px;">Create Admin Account</button>
            </form>
        </div>
        
        <?php if (!empty($existingAdmins)): ?>
            <div style="max-width: 500px; margin: 30px auto; background: #f9f9f9; padding: 20px; border-radius: 5px;">
                <h3 style="color: #667eea; margin-bottom: 15px;">Existing Admin Accounts:</h3>
                <?php foreach ($existingAdmins as $admin): ?>
                    <div style="padding: 10px; background: white; margin-bottom: 10px; border-radius: 5px; border-left: 3px solid #667eea;">
                        <strong>Username:</strong> <?php echo htmlspecialchars($admin['adminUsername']); ?><br>
                        <?php if ($admin['adminName']): ?>
                            <strong>Name:</strong> <?php echo htmlspecialchars($admin['adminName']); ?><br>
                        <?php endif; ?>
                        <small>Created: <?php echo date('Y-m-d H:i', strtotime($admin['createdAt'])); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
