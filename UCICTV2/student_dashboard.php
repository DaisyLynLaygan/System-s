<?php
/**
 * Student Dashboard
 * Main page after student login
 */
require_once 'config.php';

// Check if student is logged in
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Get student information
$studentId = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM registration WHERE idNum = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - UC ICT Congress</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h1>
        <p style="text-align: right; margin-bottom: 20px;">
            <a href="logout.php" class="back-button">Logout</a>
        </p>
        
        <div style="background: #e7f3ff; padding: 20px; border-radius: 10px; margin-bottom: 30px;">
            <h2>Your Information</h2>
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 10px; font-weight: bold;">ID Number:</td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($student['idNum']); ?></td>
                </tr>
                <tr>
                    <td style="padding: 10px; font-weight: bold;">Name:</td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($student['studLName'] . ', ' . $student['studFName']); ?></td>
                </tr>
                <tr>
                    <td style="padding: 10px; font-weight: bold;">Campus:</td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($student['campus']); ?></td>
                </tr>
                <tr>
                    <td style="padding: 10px; font-weight: bold;">Approval Status:</td>
                    <td style="padding: 10px;">
                        <span style="color: <?php 
                            echo $student['approvalStatus'] == 'Approved' ? 'green' : 
                                ($student['approvalStatus'] == 'Rejected' ? 'red' : 'orange'); 
                        ?>; font-weight: bold;">
                            <?php echo htmlspecialchars($student['approvalStatus'] ?? 'Pending'); ?>
                        </span>
                    </td>
                </tr>
                <?php if ($student['amountPaid']): ?>
                <tr>
                    <td style="padding: 10px; font-weight: bold;">Amount Paid:</td>
                    <td style="padding: 10px;">₱<?php echo number_format($student['amountPaid'], 2); ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td style="padding: 10px; font-weight: bold;">Attendance Status:</td>
                    <td style="padding: 10px;">
                        <span style="color: <?php echo $student['attended'] == 'Yes' ? 'green' : 'red'; ?>; font-weight: bold;">
                            <?php echo $student['attended']; ?>
                        </span>
                    </td>
                </tr>
            </table>
        </div>
        
        <h2>Available Actions</h2>
        <div class="menu-container">
            <a href="join_request.php" class="menu-button" style="background-color: #28a745; font-size: 18px;">💰 Pay/Join ICT Congress</a>
            <a href="student_attendance.php" class="menu-button" style="background-color: #17a2b8; font-size: 18px;">📋 Check My Attendance</a>
        </div>
    </div>
</body>
</html>

