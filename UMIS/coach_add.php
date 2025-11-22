<?php
// ============================================
// ADD COACH PROFILE PAGE (CREATE)
// ============================================
// This page allows coach to create their profile
// Coach must be registered first, then they can create their profile

require_once 'config.php';

// Check if user is logged in and is a coach
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'coach') {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";
$userName = $_SESSION['userName'];

// Check if coach profile already exists
$checkQuery = "SELECT userName FROM coach WHERE userName = :userName";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->bindParam(':userName', $userName);
$checkStmt->execute();

if ($checkStmt->rowCount() > 0) {
    // Profile already exists, redirect to edit page
    header("Location: coach_edit.php");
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
        // Insert coach profile into database
        $insertQuery = "INSERT INTO coach (userName, fName, lName, mobile, deptID) 
                       VALUES (:userName, :fName, :lName, :mobile, :deptID)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindParam(':userName', $userName);
        $insertStmt->bindParam(':fName', $fName);
        $insertStmt->bindParam(':lName', $lName);
        $insertStmt->bindParam(':mobile', $mobile);
        $insertStmt->bindParam(':deptID', $deptID);
        
        // Try to execute the query
        if ($insertStmt->execute()) {
            $success = "Coach profile created successfully!";
            // Redirect after 2 seconds
            header("refresh:2;url=coach_edit.php");
        } else {
            $error = "Failed to create profile. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Coach Profile - UC Intramurals</title>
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
        <h1>👨‍🏫 Create Coach Profile</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>ID Number (Username):</label>
                <input type="text" value="<?php echo htmlspecialchars($userName); ?>" disabled>
                <small style="color: #666;">This is your registered ID number</small>
            </div>
            
            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="fName" required placeholder="Enter your first name">
            </div>
            
            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="lName" required placeholder="Enter your last name">
            </div>
            
            <div class="form-group">
                <label>Mobile Number:</label>
                <input type="text" name="mobile" required placeholder="Enter your mobile number">
            </div>
            
            <div class="form-group">
                <label>Department:</label>
                <select name="deptID" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo $dept['deptID']; ?>">
                        <?php echo htmlspecialchars($dept['deptName']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit">Create Profile</button>
            <a href="index.php" class="btn-cancel">Cancel</a>
        </form>
        
        <div class="back-link">
            <a href="index.php">← Back to Menu</a>
        </div>
    </div>
</body>
</html>
