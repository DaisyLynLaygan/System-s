<?php
/**
 * Admin Login Page
 * Allows admins to login to manage the system
 */
require_once 'config.php';

$error_message = '';

// Check if already logged in as admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin_dashboard.php');
    exit();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (!empty($username) && !empty($password)) {
        try {
            // Check if admins table exists
            $checkTable = $conn->query("SHOW TABLES LIKE 'admins'");
            if ($checkTable->rowCount() > 0) {
                // Check admin credentials
                $stmt = $conn->prepare("SELECT * FROM admins WHERE adminUsername = ? AND adminPassword = ?");
                $stmt->execute([$username, $password]);
                $admin = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($admin) {
                    // Login successful
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $admin['adminID'];
                    $_SESSION['admin_username'] = $admin['adminUsername'];
                    $_SESSION['admin_name'] = $admin['adminName'];
                    
                    header('Location: admin_dashboard.php');
                    exit();
                } else {
                    $error_message = "Invalid username or password!";
                }
            } else {
                $error_message = "No admin accounts found! Please run create_admin.php first to create an admin account.";
            }
        } catch(PDOException $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    } else {
        $error_message = "Please fill in all fields!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Login</h1>
        <p style="text-align: center; margin-bottom: 20px;">
            <a href="index.php" class="back-button">← Back to Home</a>
        </p>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <div style="max-width: 500px; margin: 0 auto;">
            <form method="POST" action="admin_login.php">
                <div class="form-group">
                    <label>Username: *</label>
                    <input type="text" name="username" required autofocus>
                </div>
                
                <div class="form-group">
                    <label>Password: *</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 18px; padding: 15px;">Login</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px; color: #666; font-size: 12px;">
                <em>For initial setup, access <code>create_admin.php</code> directly (not shown in public UI for security)</em>
            </p>
        </div>
    </div>
</body>
</html>
