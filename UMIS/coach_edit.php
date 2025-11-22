<?php
// ============================================
// EDIT COACH PROFILE PAGE (UPDATE)
// ============================================
// This page allows coach to edit their profile

require_once 'config.php';

// Check if user is logged in and is a coach
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'coach') {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";
$userName = $_SESSION['userName'];

// Get coach profile
$query = "SELECT * FROM coach WHERE userName = :userName";
$stmt = $conn->prepare($query);
$stmt->bindParam(':userName', $userName);
$stmt->execute();
$coach = $stmt->fetch(PDO::FETCH_ASSOC);

// If profile doesn't exist, redirect to create
if (!$coach) {
    header("Location: coach_add.php");
    exit();
}

// Get all departments for dropdown
$deptQuery = "SELECT deptID, deptName FROM department ORDER BY deptName";
$deptStmt = $conn->prepare($deptQuery);
$deptStmt->execute();
$departments = $deptStmt->fetchAll(PDO::FETCH_ASSOC);

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $fName = trim($_POST['fName']);
    $lName = trim($_POST['lName']);
    $mobile = trim($_POST['mobile']);
    $deptID = intval($_POST['deptID']);
    
    // Validate input
    if (empty($fName) || empty($lName) || empty($mobile) || $deptID <= 0) {
        $error = "All fields are required!";
    } else {
        // Update coach profile
        $updateQuery = "UPDATE coach SET fName = :fName, lName = :lName, mobile = :mobile, deptID = :deptID 
                       WHERE userName = :userName";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':fName', $fName);
        $updateStmt->bindParam(':lName', $lName);
        $updateStmt->bindParam(':mobile', $mobile);
        $updateStmt->bindParam(':deptID', $deptID);
        $updateStmt->bindParam(':userName', $userName);
        
        // Try to execute the query
        if ($updateStmt->execute()) {
            $success = "Profile updated successfully!";
            // Refresh coach data
            $coach['fName'] = $fName;
            $coach['lName'] = $lName;
            $coach['mobile'] = $mobile;
            $coach['deptID'] = $deptID;
        } else {
            $error = "Failed to update profile. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Coach Profile - UC Intramurals</title>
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
        
        input, select {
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
        <h1>✏️ Edit Coach Profile</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>ID Number (Username):</label>
                <input type="text" value="<?php echo htmlspecialchars($coach['userName']); ?>" disabled>
            </div>
            
            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="fName" value="<?php echo htmlspecialchars($coach['fName']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="lName" value="<?php echo htmlspecialchars($coach['lName']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Mobile Number:</label>
                <input type="text" name="mobile" value="<?php echo htmlspecialchars($coach['mobile']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Department:</label>
                <select name="deptID" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo $dept['deptID']; ?>" <?php echo $coach['deptID'] == $dept['deptID'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($dept['deptName']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit">Update Profile</button>
            <a href="index.php" class="btn-cancel">Cancel</a>
        </form>
        
        <div class="back-link">
            <a href="index.php">← Back to Menu</a>
        </div>
    </div>
</body>
</html>
