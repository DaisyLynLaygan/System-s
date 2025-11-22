<?php
/**
 * Student Registration Page
 * Allows students to register themselves with password
 */
require_once 'config.php';

$message = '';
$messageType = '';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idNum = trim($_POST['idNum']);
    $campus = $_POST['campus'];
    $studFName = trim($_POST['studFName']);
    $studLName = trim($_POST['studLName']);
    $amountPaid = $_POST['amountPaid'];
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);
    
    // Validation
    if (empty($idNum) || empty($campus) || empty($studFName) || empty($studLName) || empty($amountPaid) || empty($password)) {
        $message = "Please fill in all required fields!";
        $messageType = "error";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match!";
        $messageType = "error";
    } elseif (strlen($password) < 4) {
        $message = "Password must be at least 4 characters long!";
        $messageType = "error";
    } else {
        try {
            // Check if ID number already exists
            $checkStmt = $conn->prepare("SELECT * FROM registration WHERE idNum = ?");
            $checkStmt->execute([$idNum]);
            if ($checkStmt->fetch()) {
                $message = "ID Number already registered! Please use a different ID or login if you already have an account.";
                $messageType = "error";
            } else {
                // Insert new registration with password and amount paid
                $stmt = $conn->prepare("INSERT INTO registration (idNum, campus, studFName, studLName, amountPaid, attended, password) VALUES (?, ?, ?, ?, ?, 'No', ?)");
                $stmt->execute([$idNum, $campus, $studFName, $studLName, $amountPaid, $password]);
                $message = "Registration successful! You can now login with your ID Number and password.";
                $messageType = "success";
                
                // Clear form after successful registration
                $_POST = array();
            }
        } catch(PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $messageType = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Student Registration</h1>
        <p style="text-align: center; margin-bottom: 20px;">
            <a href="index.php" class="back-button">← Back to Home</a> | 
            <a href="login.php" class="back-button">Already have an account? Login</a>
        </p>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div style="max-width: 600px; margin: 0 auto;">
            <h2>Register Your Account</h2>
            <form method="POST" action="register.php">
                <div class="form-group">
                    <label>ID Number: *</label>
                    <input type="text" name="idNum" value="<?php echo isset($_POST['idNum']) ? htmlspecialchars($_POST['idNum']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Campus: *</label>
                    <select name="campus" required>
                        <option value="">Select Campus</option>
                        <option value="Main" <?php echo (isset($_POST['campus']) && $_POST['campus'] == 'Main') ? 'selected' : ''; ?>>Main</option>
                        <option value="Banilad" <?php echo (isset($_POST['campus']) && $_POST['campus'] == 'Banilad') ? 'selected' : ''; ?>>Banilad</option>
                        <option value="LM" <?php echo (isset($_POST['campus']) && $_POST['campus'] == 'LM') ? 'selected' : ''; ?>>LM</option>
                        <option value="Pardo" <?php echo (isset($_POST['campus']) && $_POST['campus'] == 'Pardo') ? 'selected' : ''; ?>>Pardo</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>First Name: *</label>
                    <input type="text" name="studFName" value="<?php echo isset($_POST['studFName']) ? htmlspecialchars($_POST['studFName']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Last Name: *</label>
                    <input type="text" name="studLName" value="<?php echo isset($_POST['studLName']) ? htmlspecialchars($_POST['studLName']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Amount Paid: *</label>
                    <input type="number" name="amountPaid" step="0.01" min="0" value="<?php echo isset($_POST['amountPaid']) ? htmlspecialchars($_POST['amountPaid']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Password: *</label>
                    <input type="password" name="password" required minlength="4" placeholder="At least 4 characters">
                </div>
                
                <div class="form-group">
                    <label>Confirm Password: *</label>
                    <input type="password" name="confirmPassword" required minlength="4" placeholder="Re-enter password">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 18px; padding: 15px;">Register</button>
            </form>
        </div>
    </div>
</body>
</html>
