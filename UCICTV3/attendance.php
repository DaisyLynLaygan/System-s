<?php
/**
 * Admin Attendance Management
 * Only accessible by admins
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

$message = '';
$messageType = '';
$student = null;

// Handle attendance submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['idNum'])) {
    $idNum = $_POST['idNum'];
    
    // Check if student exists
    $stmt = $conn->prepare("SELECT * FROM registration WHERE idNum = ?");
    $stmt->execute([$idNum]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        $message = "ID is NOT YET REGISTERED";
        $messageType = "error";
    } else {
        // Check if already attended
        if ($student['attended'] == 'Yes') {
            $message = "Student's Attendance RECORD ALREADY EXISTS";
            $messageType = "error";
        } else {
            // Mark as attended
            $stmt = $conn->prepare("UPDATE registration SET attended = 'Yes' WHERE idNum = ?");
            $stmt->execute([$idNum]);
            
            // Fetch updated record
            $stmt = $conn->prepare("SELECT * FROM registration WHERE idNum = ?");
            $stmt->execute([$idNum]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $message = "Student Attendance is SUCCESSFULLY RECORDED";
            $messageType = "success";
        }
    }
}

// If ID is provided via GET (for display)
if (isset($_GET['idNum'])) {
    $idNum = $_GET['idNum'];
    $stmt = $conn->prepare("SELECT * FROM registration WHERE idNum = ?");
    $stmt->execute([$idNum]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        $message = "ID is NOT YET REGISTERED";
        $messageType = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance (Admin) - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Input ID#: <?php echo isset($_POST['idNum']) || isset($_GET['idNum']) ? htmlspecialchars($_POST['idNum'] ?? $_GET['idNum']) : ''; ?> | <a href="admin_dashboard.php" class="back-button">Back to Menu</a></h1>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Attendance Form -->
        <form method="POST" action="attendance.php">
            <div class="form-group">
                <label>Enter Student ID Number:</label>
                <input type="text" name="idNum" value="<?php echo isset($_POST['idNum']) || isset($_GET['idNum']) ? htmlspecialchars($_POST['idNum'] ?? $_GET['idNum']) : ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Mark Attendance</button>
        </form>
        
        <!-- Display Student Information if found -->
        <?php if ($student && $messageType == 'success'): ?>
            <h2>Student Attendance Record</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID#</th>
                        <th>Name</th>
                        <th>Campus</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo htmlspecialchars($student['idNum']); ?></td>
                        <td><?php echo htmlspecialchars($student['studLName'] . ', ' . $student['studFName']); ?></td>
                        <td><?php echo htmlspecialchars($student['campus']); ?></td>
                        <td><?php echo number_format($student['amountPaid'], 2); ?></td>
                        <td>Attended</td>
                    </tr>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
