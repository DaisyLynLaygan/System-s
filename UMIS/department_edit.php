<?php
// ============================================
// EDIT DEPARTMENT PAGE (UPDATE)
// ============================================
// This page allows admin to edit an existing department

require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

// Get department ID from URL
$deptID = isset($_GET['id']) ? $_GET['id'] : 0;

// Get department information
$query = "SELECT * FROM department WHERE deptID = :deptID";
$stmt = $conn->prepare($query);
$stmt->bindParam(':deptID', $deptID);
$stmt->execute();
$department = $stmt->fetch(PDO::FETCH_ASSOC);

// If department not found, redirect
if (!$department) {
    header("Location: department_list.php");
    exit();
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $deptName = trim($_POST['deptName']);
    
    // Validate input
    if (empty($deptName)) {
        $error = "Department name is required!";
    } else {
        // Check if another department with same name exists
        $checkQuery = "SELECT deptID FROM department WHERE deptName = :deptName AND deptID != :deptID";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bindParam(':deptName', $deptName);
        $checkStmt->bindParam(':deptID', $deptID);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            $error = "Department name already exists!";
        } else {
            // Update department in database
            $updateQuery = "UPDATE department SET deptName = :deptName WHERE deptID = :deptID";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bindParam(':deptName', $deptName);
            $updateStmt->bindParam(':deptID', $deptID);
            
            // Try to execute the query
            if ($updateStmt->execute()) {
                $success = "Department updated successfully!";
                // Update the department variable to show new name
                $department['deptName'] = $deptName;
            } else {
                $error = "Failed to update department. Please try again.";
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
    <title>Edit Department - UC Intramurals</title>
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
            text-decoration: none;
            display: inline-block;
            padding: 12px 30px;
            color: white;
            border-radius: 5px;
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
        <h1>✏️ Edit Department</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Department ID:</label>
                <input type="text" value="<?php echo htmlspecialchars($department['deptID']); ?>" disabled>
            </div>
            
            <div class="form-group">
                <label>Department Name:</label>
                <input type="text" name="deptName" value="<?php echo htmlspecialchars($department['deptName']); ?>" required>
            </div>
            
            <button type="submit">Update Department</button>
            <a href="department_list.php" class="btn-cancel">Cancel</a>
        </form>
        
        <div class="back-link">
            <a href="department_list.php">← Back to Department List</a>
        </div>
    </div>
</body>
</html>

