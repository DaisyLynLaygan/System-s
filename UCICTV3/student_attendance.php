<?php
/**
 * Student Attendance View
 * Students can view their own attendance status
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
    <title>My Attendance - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>My Attendance</h1>
        <p style="text-align: center; margin-bottom: 20px;">
            <a href="student_dashboard.php" class="back-button">← Back to Dashboard</a>
        </p>
        
        <div style="background: #e7f3ff; padding: 20px; border-radius: 10px; margin-bottom: 30px;">
            <h2>Attendance Information</h2>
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
                    <td style="padding: 10px; font-weight: bold;">Attendance Status:</td>
                    <td style="padding: 10px;">
                        <?php if ($student['attended'] == 'Yes'): ?>
                            <span style="color: green; font-weight: bold; font-size: 18px;">✅ ATTENDED</span>
                            <p style="margin-top: 10px; color: #666;">You have successfully attended the ICT Congress.</p>
                        <?php else: ?>
                            <span style="color: red; font-weight: bold; font-size: 18px;">❌ NOT ATTENDED</span>
                            <p style="margin-top: 10px; color: #666;">Your attendance has not been recorded yet. Please contact the admin or event organizer.</p>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        </div>
        
        <div style="background: #fff3cd; padding: 15px; border-radius: 5px; border: 1px solid #ffeaa7;">
            <strong>Note:</strong> Attendance is marked by the admin during the event. If you have any questions about your attendance status, please contact the event organizer.
        </div>
    </div>
</body>
</html>
