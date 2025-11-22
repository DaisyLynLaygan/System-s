<?php
/**
 * Student Login Page
 * Allows students to login with their ID Number and password
 */
require_once 'config.php';

$error_message = '';

// Check if already logged in
if (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true) {
    header('Location: student_dashboard.php');
    exit();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idNum = trim($_POST['idNum']);
    $password = trim($_POST['password']);
    
    if (!empty($idNum) && !empty($password)) {
        try {
            $stmt = $conn->prepare("SELECT * FROM registration WHERE idNum = ? AND password = ?");
            $stmt->execute([$idNum, $password]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($student) {
                // Login successful
                $_SESSION['student_logged_in'] = true;
                $_SESSION['student_id'] = $student['idNum'];
                $_SESSION['student_name'] = $student['studFName'] . ' ' . $student['studLName'];
                $_SESSION['student_campus'] = $student['campus'];
                
                header('Location: student_dashboard.php');
                exit();
            } else {
                $error_message = "Invalid ID Number or password!";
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
    <title>Student Login - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Student Login</h1>
        <p style="text-align: center; margin-bottom: 20px;">
            <a href="index.php" class="back-button">← Back to Home</a> | 
            <a href="register.php" class="back-button">Don't have an account? Register</a>
        </p>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <div style="max-width: 500px; margin: 0 auto;">
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label>ID Number: *</label>
                    <input type="text" name="idNum" required autofocus>
                </div>
                
                <div class="form-group">
                    <label>Password: *</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 18px; padding: 15px;">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
