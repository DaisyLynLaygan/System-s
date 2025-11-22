<?php
// Edit Department Page
// This page allows editing an existing department

require_once 'config.php';

// Get department code from URL
$depCode = $_GET['code'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $depName = $_POST['depName'];
    $depHead = $_POST['depHead'];
    $depTelNo = $_POST['depTelNo'];
    
    // Update department
    $sql = "UPDATE Departments SET depName='$depName', depHead='$depHead', depTelNo='$depTelNo' 
            WHERE depCode='$depCode'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: departments.php?msg=updated");
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Fetch department data
$sql = "SELECT * FROM Departments WHERE depCode = $depCode";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Department</title>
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
        input[type="text"], input[type="number"] {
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
        <h1>Edit Department</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Department Code:</label>
                <input type="text" value="<?php echo $row['depCode']; ?>" disabled>
                <small style="color: #666;">(Code cannot be changed)</small>
            </div>
            
            <div class="form-group">
                <label for="depName">Department Name:</label>
                <input type="text" id="depName" name="depName" value="<?php echo $row['depName']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="depHead">Department Head:</label>
                <input type="text" id="depHead" name="depHead" value="<?php echo $row['depHead']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="depTelNo">Telephone Number:</label>
                <input type="text" id="depTelNo" name="depTelNo" value="<?php echo $row['depTelNo']; ?>" required>
            </div>
            
            <button type="submit" class="btn-submit">Update Department</button>
            <a href="departments.php" class="btn-back">Cancel</a>
        </form>
    </div>
</body>
</html>

