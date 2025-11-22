<?php
// ============================================
// ADD EVENT PAGE (CREATE)
// ============================================
// This page allows tournament manager to add a new event

require_once 'config.php';

// Check if user is logged in and is tournament manager or admin
if (!isset($_SESSION['userName']) || ($_SESSION['role'] != 'tournament manager' && $_SESSION['role'] != 'admin')) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

// Get current user (tournament manager or admin)
$tournamentManager = $_SESSION['userName'];
$userRole = $_SESSION['role'];

// If admin is creating event, they need to select a tournament manager
// If tournament manager, use their own ID

// Get list of tournament managers for admin to select
$tournamentManagers = [];
if ($userRole == 'admin') {
    $tmQuery = "SELECT userName, fName, lName FROM tournamentmanager ORDER BY lName, fName";
    $tmStmt = $conn->prepare($tmQuery);
    $tmStmt->execute();
    $tournamentManagers = $tmStmt->fetchAll(PDO::FETCH_ASSOC);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $category = $_POST['category'];
    $eventName = trim($_POST['eventName']);
    $noOfParticipant = intval($_POST['noOfParticipant']);
    $noOfMen = isset($_POST['noOfMen']) ? intval($_POST['noOfMen']) : 0;
    $noOfWomen = isset($_POST['noOfWomen']) ? intval($_POST['noOfWomen']) : 0;
    
    // If admin, get tournament manager from form; if tournament manager, use their own ID
    if ($userRole == 'admin') {
        $selectedTM = isset($_POST['tournamentManager']) ? trim($_POST['tournamentManager']) : '';
        if (empty($selectedTM)) {
            $error = "Please select a tournament manager!";
        } else {
            $tournamentManager = $selectedTM;
        }
    }
    
    // Validate input
    if (empty($eventName) || empty($category) || $noOfParticipant <= 0) {
        $error = "All fields are required and number of participants must be greater than 0!";
    } elseif (empty($error)) {
        // Insert new event into database
        $insertQuery = "INSERT INTO event (category, eventName, noOfParticipant, noOfMen, noOfWomen, tournamentManager) 
                       VALUES (:category, :eventName, :noOfParticipant, :noOfMen, :noOfWomen, :tournamentManager)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindParam(':category', $category);
        $insertStmt->bindParam(':eventName', $eventName);
        $insertStmt->bindParam(':noOfParticipant', $noOfParticipant);
        $insertStmt->bindParam(':noOfMen', $noOfMen);
        $insertStmt->bindParam(':noOfWomen', $noOfWomen);
        $insertStmt->bindParam(':tournamentManager', $tournamentManager);
        
        // Try to execute the query
        if ($insertStmt->execute()) {
            $success = "Event added successfully!";
            // Redirect after 2 seconds
            header("refresh:2;url=event_list.php");
        } else {
            $error = "Failed to add event. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event - UC Intramurals</title>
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
        <h1>➕ Add New Event</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Category:</label>
                <select name="category" required>
                    <option value="">Select Category</option>
                    <option value="Athletic">Athletic</option>
                    <option value="Cultural">Cultural</option>
                    <option value="Academic">Academic</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Event Name:</label>
                <input type="text" name="eventName" required placeholder="e.g., Volleyball Men, Volleyball Women">
            </div>
            
            <div class="form-group">
                <label>Total Number of Participants:</label>
                <input type="number" name="noOfParticipant" required min="1" placeholder="Enter total number of participants">
            </div>
            
            <div class="form-group">
                <label>Number of Male Participants (Optional):</label>
                <input type="number" name="noOfMen" min="0" placeholder="Enter number of male participants">
            </div>
            
            <div class="form-group">
                <label>Number of Female Participants (Optional):</label>
                <input type="number" name="noOfWomen" min="0" placeholder="Enter number of female participants">
            </div>
            
            <?php if ($userRole == 'admin' && count($tournamentManagers) > 0): ?>
            <div class="form-group">
                <label>Tournament Manager:</label>
                <select name="tournamentManager" required>
                    <option value="">Select Tournament Manager</option>
                    <?php foreach ($tournamentManagers as $tm): ?>
                    <option value="<?php echo htmlspecialchars($tm['userName']); ?>">
                        <?php echo htmlspecialchars($tm['fName'] . ' ' . $tm['lName']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php elseif ($userRole == 'admin' && count($tournamentManagers) == 0): ?>
            <div class="error">
                No tournament managers found. Please create a tournament manager profile first.
            </div>
            <?php endif; ?>
            
            <button type="submit">Save Event</button>
            <a href="event_list.php" class="btn-cancel">Cancel</a>
        </form>
        
        <div class="back-link">
            <a href="event_list.php">← Back to Event List</a>
        </div>
    </div>
</body>
</html>

