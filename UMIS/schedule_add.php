<?php
// ============================================
// ADD SCHEDULE PAGE (CREATE)
// ============================================
// This page allows admin to create a new schedule

require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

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
        // Insert new schedule into database
        $insertQuery = "INSERT INTO schedule (eventID, scheduleDate, scheduleTime, inCharge, sbnUccp) 
                       VALUES (:eventID, :scheduleDate, :scheduleTime, :inCharge, :sbnUccp)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindParam(':eventID', $eventID);
        $insertStmt->bindParam(':scheduleDate', $scheduleDate);
        $insertStmt->bindParam(':scheduleTime', $scheduleTime);
        $insertStmt->bindParam(':inCharge', $inCharge);
        $insertStmt->bindParam(':sbnUccp', $sbnUccp);
        
        // Try to execute the query
        if ($insertStmt->execute()) {
            $success = "Schedule created successfully!";
            // Redirect after 2 seconds
            header("refresh:2;url=schedule_list.php");
        } else {
            $error = "Failed to create schedule. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Schedule - UC Intramurals</title>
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
        <h1>📅 Add Schedule</h1>
        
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
                    <option value="<?php echo $event['eventID']; ?>">
                        <?php echo htmlspecialchars($event['category'] . ' - ' . $event['eventName']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Date: <span style="color: red;">*</span></label>
                <input type="date" name="scheduleDate" required>
            </div>
            
            <div class="form-group">
                <label>Time: <span style="color: red;">*</span></label>
                <input type="time" name="scheduleTime" required>
            </div>
            
            <div class="form-group">
                <label>Person In Charge: <span style="color: red;">*</span></label>
                <input type="text" name="inCharge" required placeholder="Enter name of person in charge">
            </div>
            
            <div class="form-group">
                <label>SBN/UCCP (Optional):</label>
                <input type="text" name="sbnUccp" placeholder="Enter SBN/UCCP information">
            </div>
            
            <button type="submit">Save Schedule</button>
            <a href="schedule_list.php" class="btn-cancel">Cancel</a>
        </form>
        
        <div class="back-link">
            <a href="schedule_list.php">← Back to Schedule List</a>
        </div>
    </div>
</body>
</html>

