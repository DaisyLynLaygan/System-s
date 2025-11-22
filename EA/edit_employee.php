<?php
// Edit Employee Page
// This page allows editing an existing employee

require_once 'config.php';

// Get employee ID from URL
$empID = $_GET['id'];

// Fetch all departments for dropdown
$deptSql = "SELECT * FROM Departments ORDER BY depCode";
$deptResult = mysqli_query($conn, $deptSql);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $depCode = $_POST['depCode'];
    $empFName = $_POST['empFName'];
    $empLName = $_POST['empLName'];
    $empRPH = $_POST['empRPH'];
    
    // Update employee
    $sql = "UPDATE Employees SET depCode='$depCode', empFName='$empFName', empLName='$empLName', empRPH='$empRPH' 
            WHERE empID='$empID'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: employees.php?msg=updated");
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Fetch employee data
$sql = "SELECT * FROM Employees WHERE empID = $empID";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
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
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn-submit, .btn-back {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }
        .btn-submit {
            background: #28a745;
            color: white;
        }
        .btn-back {
            background: #6c757d;
            color: white;
        }
        .btn-submit:hover, .btn-back:hover {
            opacity: 0.8;
        }
        .error {
            color: #dc3545;
            margin-bottom: 20px;
            padding: 10px;
            background: #f8d7da;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Employee</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Employee ID:</label>
                <input type="text" value="<?php echo $row['empID']; ?>" disabled>
                <small style="color: #666;">(ID cannot be changed)</small>
            </div>
            
            <div class="form-group">
                <label for="depCode">Department:</label>
                <select id="depCode" name="depCode" required>
                    <?php
                    mysqli_data_seek($deptResult, 0); // Reset pointer
                    while ($dept = mysqli_fetch_assoc($deptResult)) {
                        $selected = ($dept['depCode'] == $row['depCode']) ? 'selected' : '';
                        echo "<option value='" . $dept['depCode'] . "' $selected>" . $dept['depCode'] . " - " . $dept['depName'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="empFName">First Name:</label>
                <input type="text" id="empFName" name="empFName" value="<?php echo $row['empFName']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="empLName">Last Name:</label>
                <input type="text" id="empLName" name="empLName" value="<?php echo $row['empLName']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="empRPH">Rate Per Hour:</label>
                <input type="number" id="empRPH" name="empRPH" step="0.01" value="<?php echo $row['empRPH']; ?>" required>
            </div>
            
            <button type="submit" class="btn-submit">Update Employee</button>
            <a href="employees.php" class="btn-back">Cancel</a>
        </form>
    </div>
</body>
</html>

