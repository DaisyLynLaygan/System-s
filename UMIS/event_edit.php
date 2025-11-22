<?php
// ============================================
// EDIT EVENT PAGE (UPDATE)
// ============================================
// This page allows tournament manager to edit an existing event

require_once 'config.php';

// Check if user is logged in and is tournament manager or admin
if (!isset($_SESSION['userName']) || ($_SESSION['role'] != 'tournament manager' && $_SESSION['role'] != 'admin')) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

// Get event ID from URL
$eventID = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get event information
$query = "SELECT * FROM event WHERE eventID = :eventID";
$stmt = $conn->prepare($query);
$stmt->bindParam(':eventID', $eventID);
$stmt->execute();
$event = $stmt->fetch(PDO::FETCH_ASSOC);

// If event not found, redirect
if (!$event) {
    header("Location: event_list.php");
    exit();
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $category = $_POST['category'];
    $eventName = trim($_POST['eventName']);
    $noOfParticipant = intval($_POST['noOfParticipant']);
    $noOfMen = isset($_POST['noOfMen']) ? intval($_POST['noOfMen']) : 0;
    $noOfWomen = isset($_POST['noOfWomen']) ? intval($_POST['noOfWomen']) : 0;
    
    // Validate input
    if (empty($eventName) || empty($category) || $noOfParticipant <= 0) {
        $error = "All fields are required and number of participants must be greater than 0!";
    } else {
        // Update event in database
        $updateQuery = "UPDATE event SET category = :category, eventName = :eventName, 
                       noOfParticipant = :noOfParticipant, noOfMen = :noOfMen, noOfWomen = :noOfWomen 
                       WHERE eventID = :eventID";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':category', $category);
        $updateStmt->bindParam(':eventName', $eventName);
        $updateStmt->bindParam(':noOfParticipant', $noOfParticipant);
        $updateStmt->bindParam(':noOfMen', $noOfMen);
        $updateStmt->bindParam(':noOfWomen', $noOfWomen);
        $updateStmt->bindParam(':eventID', $eventID);
        
        // Try to execute the query
        if ($updateStmt->execute()) {
            $success = "Event updated successfully!";
            // Update the event variable to show new values
            $event['category'] = $category;
            $event['eventName'] = $eventName;
            $event['noOfParticipant'] = $noOfParticipant;
            $event['noOfMen'] = $noOfMen;
            $event['noOfWomen'] = $noOfWomen;
        } else {
            $error = "Failed to update event. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - UC Intramurals</title>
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
        <h1>✏️ Edit Event</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Event ID:</label>
                <input type="text" value="<?php echo htmlspecialchars($event['eventID']); ?>" disabled>
            </div>
            
            <div class="form-group">
                <label>Category:</label>
                <select name="category" required>
                    <option value="Athletic" <?php echo $event['category'] == 'Athletic' ? 'selected' : ''; ?>>Athletic</option>
                    <option value="Cultural" <?php echo $event['category'] == 'Cultural' ? 'selected' : ''; ?>>Cultural</option>
                    <option value="Academic" <?php echo $event['category'] == 'Academic' ? 'selected' : ''; ?>>Academic</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Event Name:</label>
                <input type="text" name="eventName" value="<?php echo htmlspecialchars($event['eventName']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Total Number of Participants:</label>
                <input type="number" name="noOfParticipant" value="<?php echo htmlspecialchars($event['noOfParticipant']); ?>" required min="1">
            </div>
            
            <div class="form-group">
                <label>Number of Male Participants:</label>
                <input type="number" name="noOfMen" value="<?php echo htmlspecialchars(isset($event['noOfMen']) ? $event['noOfMen'] : 0); ?>" min="0">
            </div>
            
            <div class="form-group">
                <label>Number of Female Participants:</label>
                <input type="number" name="noOfWomen" value="<?php echo htmlspecialchars(isset($event['noOfWomen']) ? $event['noOfWomen'] : 0); ?>" min="0">
            </div>
            
            <button type="submit">Update Event</button>
            <a href="event_list.php" class="btn-cancel">Cancel</a>
        </form>
        
        <div class="back-link">
            <a href="event_list.php">← Back to Event List</a>
        </div>
    </div>
</body>
</html>

