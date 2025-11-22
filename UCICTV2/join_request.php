<?php
/**
 * Join ICT Congress Request
 * Students can submit payment/join request here
 */
require_once 'config.php';

// Check if student is logged in
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$message = '';
$messageType = '';

// Get student information
$studentId = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM registration WHERE idNum = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle join request submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_request'])) {
    $amountPaid = $_POST['amountPaid'];
    
    if (empty($amountPaid) || $amountPaid <= 0) {
        $message = "Please enter a valid amount!";
        $messageType = "error";
    } else {
        try {
            // Update student record with payment and set status to Pending
            $stmt = $conn->prepare("UPDATE registration SET amountPaid = ?, paymentDate = NOW(), approvalStatus = 'Pending' WHERE idNum = ?");
            $stmt->execute([$amountPaid, $studentId]);
            
            $message = "Your payment/join request has been submitted! Waiting for admin approval.";
            $messageType = "success";
            
            // Refresh student data
            $stmt = $conn->prepare("SELECT * FROM registration WHERE idNum = ?");
            $stmt->execute([$studentId]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $messageType = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join ICT Congress - UC ICT Congress</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Pay/Join ICT Congress</h1>
        <p style="text-align: center; margin-bottom: 20px;">
            <a href="student_dashboard.php" class="back-button">← Back to Dashboard</a>
        </p>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div style="max-width: 600px; margin: 0 auto;">
            <div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #ffeaa7;">
                <strong>Current Status:</strong> 
                <span style="color: <?php 
                    echo $student['approvalStatus'] == 'Approved' ? 'green' : 
                        ($student['approvalStatus'] == 'Rejected' ? 'red' : 'orange'); 
                ?>; font-weight: bold;">
                    <?php echo htmlspecialchars($student['approvalStatus']); ?>
                </span>
                <?php if ($student['amountPaid']): ?>
                    <br><strong>Amount Paid:</strong> ₱<?php echo number_format($student['amountPaid'], 2); ?>
                <?php endif; ?>
            </div>
            
            <?php if ($student['approvalStatus'] == 'Pending'): ?>
                <div style="background: #e7f3ff; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <p>Your request is pending admin approval. Please wait for the admin to review your payment.</p>
                </div>
            <?php elseif ($student['approvalStatus'] == 'Approved'): ?>
                <div style="background: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <p><strong>✅ Congratulations!</strong> Your request has been approved. You can now join the ICT Congress.</p>
                </div>
            <?php elseif ($student['approvalStatus'] == 'Rejected'): ?>
                <div style="background: #f8d7da; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <p><strong>⚠️ Your request was rejected.</strong> You can submit a new payment request below.</p>
                </div>
            <?php endif; ?>
            
            <?php if ($student['approvalStatus'] != 'Approved'): ?>
                <h2>Submit Payment/Join Request</h2>
                <form method="POST" action="join_request.php">
                    <div class="form-group">
                        <label>Amount to Pay: *</label>
                        <input type="number" name="amountPaid" step="0.01" min="0" required placeholder="Enter payment amount">
                        <small style="color: #666;">Enter the amount you will pay to join the ICT Congress</small>
                    </div>
                    
                    <button type="submit" name="submit_request" class="btn btn-primary" style="width: 100%; font-size: 18px; padding: 15px;">
                        Submit Payment/Join Request
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

