<?php
// Add Attendance Record Page
// This page allows recording new attendance

require_once 'config.php';

// Fetch all employees for dropdown
$empSql = "SELECT * FROM Employees ORDER BY empID";
$empResult = mysqli_query($conn, $empSql);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $empID = $_POST['empID'];
    $attDate = $_POST['attDate'];
    $attTimeIn = $_POST['attTimeIn'];
    $attTimeOut = $_POST['attTimeOut'];
    
    // Combine date and time for datetime fields
    $timeIn = $attDate . ' ' . $attTimeIn;
    $timeOut = ($attTimeOut) ? $attDate . ' ' . $attTimeOut : NULL;
    
    // Insert new attendance record
    if ($timeOut) {
        $sql = "INSERT INTO Attendance (empID, attDate, attTimeIn, attTimeOut, attStat) 
                VALUES ('$empID', '$attDate', '$timeIn', '$timeOut', 'Active')";
    } else {
        $sql = "INSERT INTO Attendance (empID, attDate, attTimeIn, attStat) 
                VALUES ('$empID', '$attDate', '$timeIn', 'Active')";
    }
    
    if (mysqli_query($conn, $sql)) {
        header("Location: attendance.php?msg=added");
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Attendance</title>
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
        input[type="text"], input[type="date"], input[type="time"], select {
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
        small {
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Record Attendance</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="empID">Employee:</label>
                <select id="empID" name="empID" required>
                    <option value="">Select Employee</option>
                    <?php
                    while ($emp = mysqli_fetch_assoc($empResult)) {
                        echo "<option value='" . $emp['empID'] . "'>" . $emp['empID'] . " - " . $emp['empLName'] . ", " . $emp['empFName'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="attDate">Date:</label>
                <input type="date" id="attDate" name="attDate" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="attTimeIn">Time In:</label>
                <input type="time" id="attTimeIn" name="attTimeIn" required>
                <small>Format: HH:MM (24-hour format)</small>
            </div>
            
            <div class="form-group">
                <label for="attTimeOut">Time Out:</label>
                <input type="time" id="attTimeOut" name="attTimeOut">
                <small>Optional - Leave blank if employee hasn't clocked out yet</small>
            </div>
            
            <button type="submit" class="btn-submit">Record Attendance</button>
            <a href="attendance.php" class="btn-back">Cancel</a>
        </form>
    </div>
</body>
</html>

