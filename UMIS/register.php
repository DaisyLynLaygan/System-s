<?php
// ============================================
// REGISTRATION PAGE
// ============================================
// This page allows users to create a new account
// Users can register as: admin, athlete, tournament manager, coach, or dean

require_once 'config.php';

$error = "";
$success = "";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $userName = trim($_POST['userName']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $role = $_POST['role'];
    
    // Validate input (check if fields are not empty)
    if (empty($userName) || empty($password) || empty($confirmPassword) || empty($role)) {
        $error = "All fields are required!";
    }
    // Check if passwords match
    elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match!";
    }
    // Check password strength (at least 6 characters)
    elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    }
    else {
        // Check if username already exists
        $checkQuery = "SELECT userName FROM registration WHERE userName = :userName";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bindParam(':userName', $userName);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            $error = "Username already exists!";
        } else {
            // Hash the password (encrypt it for security)
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user into database
            $insertQuery = "INSERT INTO registration (userName, password, confirmPassword, role) 
                           VALUES (:userName, :password, :confirmPassword, :role)";
            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->bindParam(':userName', $userName);
            $insertStmt->bindParam(':password', $hashedPassword);
            $insertStmt->bindParam(':confirmPassword', $hashedPassword);
            $insertStmt->bindParam(':role', $role);
            
            // Try to execute the query
            if ($insertStmt->execute()) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - UC Intramurals System</title>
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
            width: 100%;
            max-width: 400px;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        button:hover {
            background: #5568d3;
        }
        
        .login-link {
            text-align: center;
            margin-top: 15px;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Register</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Username (ID Number):</label>
                <input type="text" name="userName" required placeholder="Enter your ID number">
            </div>
            
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required placeholder="Enter password">
            </div>
            
            <div class="form-group">
                <label>Confirm Password:</label>
                <input type="password" name="confirmPassword" required placeholder="Confirm password">
            </div>
            
            <div class="form-group">
                <label>Role:</label>
                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="admin">Admin</option>
                    <option value="athlete">Athlete</option>
                    <option value="tournament manager">Tournament Manager</option>
                    <option value="coach">Coach</option>
                    <option value="dean">Dean</option>
                </select>
            </div>
            
            <button type="submit">Register</button>
        </form>
        
        <div class="login-link">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>
</html>

