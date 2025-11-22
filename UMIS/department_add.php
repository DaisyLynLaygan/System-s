<?php
// ============================================
// ADD DEPARTMENT PAGE (CREATE)
// ============================================
// This page allows admin to add a new department

require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $deptName = trim($_POST['deptName']);
    
    // Validate input
    if (empty($deptName)) {
        $error = "Department name is required!";
    } else {
        // Check if department already exists
        $checkQuery = "SELECT deptID FROM department WHERE deptName = :deptName";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bindParam(':deptName', $deptName);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            $error = "Department already exists!";
        } else {
            // Insert new department into database
            $insertQuery = "INSERT INTO department (deptName) VALUES (:deptName)";
            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->bindParam(':deptName', $deptName);
            
            // Try to execute the query
            if ($insertStmt->execute()) {
                $success = "Department added successfully!";
                // Redirect after 2 seconds
                header("refresh:2;url=department_list.php");
            } else {
                $error = "Failed to add department. Please try again.";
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
    <title>Add Department - UC Intramurals</title>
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
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        h1 {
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
        
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        button {
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-right: 10px;
        }
        
        button:hover {
            background: #5568d3;
        }
        
        .btn-cancel {
            background: #6c757d;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
        }
        
        .back-link {
            margin-top: 20px;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Add New Department</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Department Name:</label>
                <input type="text" name="deptName" required placeholder="e.g., College of Computer Studies">
            </div>
            
            <button type="submit">Save Department</button>
            <a href="department_list.php" class="btn btn-cancel" style="text-decoration: none; display: inline-block; padding: 12px 30px; background: #6c757d; color: white; border-radius: 5px;">Cancel</a>
        </form>
        
        <div class="back-link">
            <a href="department_list.php">← Back to Department List</a>
        </div>
    </div>
</body>
</html>

