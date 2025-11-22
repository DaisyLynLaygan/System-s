<?php
// ============================================
// EDIT SCHEDULE PAGE (UPDATE)
// ============================================
// This page allows admin to edit an existing schedule

require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

// Get schedule ID from URL
$scheduleID = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get schedule information
$query = "SELECT s.*, e.eventName, e.category FROM schedule s 
          LEFT JOIN event e ON s.eventID = e.eventID 
          WHERE s.scheduleID = :scheduleID";
$stmt = $conn->prepare($query);
$stmt->bindParam(':scheduleID', $scheduleID);
$stmt->execute();
$schedule = $stmt->fetch(PDO::FETCH_ASSOC);

// If schedule not found, redirect
if (!$schedule) {
    header("Location: schedule_list.php");
    exit();
}

// Get all events for dropdown
$eventQuery = "SELECT eventID, eventName, category FROM event ORDER BY category, eventName";
$eventStmt = $conn->prepare($eventQuery);
$eventStmt->execute();
$events = $eventStmt->fetchAll(PDO::FETCH_ASSOC);

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $eventID = intval($_POST['eventID']);
    $scheduleDate = $_POST['scheduleDate'];
    $scheduleTime = $_POST['scheduleTime'];
    $inCharge = trim($_POST['inCharge']);
    $sbnUccp = trim($_POST['sbnUccp']);
    
    // Validate input
    if (empty($scheduleDate) || empty($scheduleTime) || empty($inCharge) || $eventID <= 0) {
        $error = "All required fields must be filled!";
    } else {
        // Update schedule in database
        $updateQuery = "UPDATE schedule SET eventID = :eventID, scheduleDate = :scheduleDate, 
                       scheduleTime = :scheduleTime, inCharge = :inCharge, sbnUccp = :sbnUccp 
                       WHERE scheduleID = :scheduleID";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':eventID', $eventID);
        $updateStmt->bindParam(':scheduleDate', $scheduleDate);
        $updateStmt->bindParam(':scheduleTime', $scheduleTime);
        $updateStmt->bindParam(':inCharge', $inCharge);
        $updateStmt->bindParam(':sbnUccp', $sbnUccp);
        $updateStmt->bindParam(':scheduleID', $scheduleID);
        
        // Try to execute the query
        if ($updateStmt->execute()) {
            $success = "Schedule updated successfully!";
            // Refresh schedule data
            $stmt->execute();
            $schedule = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = "Failed to update schedule. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Schedule - UC Intramurals</title>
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
        <h1>✏️ Edit Schedule</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Event: <span style="color: red;">*</span></label>
                <select name="eventID" required>
                    <option value="">Select Event</option>
                    <?php foreach ($events as $event): ?>
                    <option value="<?php echo $event['eventID']; ?>" 
                        <?php echo $schedule['eventID'] == $event['eventID'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($event['category'] . ' - ' . $event['eventName']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Date: <span style="color: red;">*</span></label>
                <input type="date" name="scheduleDate" value="<?php echo htmlspecialchars($schedule['scheduleDate']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Time: <span style="color: red;">*</span></label>
                <input type="time" name="scheduleTime" value="<?php echo htmlspecialchars($schedule['scheduleTime']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Person In Charge: <span style="color: red;">*</span></label>
                <input type="text" name="inCharge" value="<?php echo htmlspecialchars($schedule['inCharge']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>SBN/UCCP (Optional):</label>
                <input type="text" name="sbnUccp" value="<?php echo htmlspecialchars($schedule['sbnUccp'] ?? ''); ?>" placeholder="Enter SBN/UCCP information">
            </div>
            
            <button type="submit">Update Schedule</button>
            <a href="schedule_list.php" class="btn-cancel">Cancel</a>
        </form>
        
        <div class="back-link">
            <a href="schedule_list.php">← Back to Schedule List</a>
        </div>
    </div>
</body>
</html>

