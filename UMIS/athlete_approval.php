<?php
// ============================================
// ATHLETE APPROVAL PAGE
// ============================================
// This page allows Coach/Dean/Admin to approve or disapprove athlete profiles

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['userName'])) {
    header("Location: login.php");
    exit();
}

$userRole = $_SESSION['role'];
$userName = $_SESSION['userName'];

// Only coach, dean, and admin can access this
if (!in_array($userRole, ['coach', 'dean', 'admin'])) {
    header("Location: index.php");
    exit();
}

$error = "";
$success = "";

// Get athlete ID from URL
$athleteID = isset($_GET['id']) ? trim($_GET['id']) : '';

if (empty($athleteID)) {
    header("Location: athlete_list.php");
    exit();
}

// Get athlete profile
$query = "SELECT a.*, e.eventName, e.category, d.deptName, c.fName as coachFName, c.lName as coachLName,
          dean.fName as deanFName, dean.lName as deanLName
          FROM athletesprofile a
          LEFT JOIN event e ON a.eventID = e.eventID
          LEFT JOIN department d ON a.deptID = d.deptID
          LEFT JOIN coach c ON a.coachID = c.userName
          LEFT JOIN dean ON a.deanID = dean.userName
          WHERE a.idNum = :idNum";
$stmt = $conn->prepare($query);
$stmt->bindParam(':idNum', $athleteID);
$stmt->execute();
$athlete = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$athlete) {
    header("Location: athlete_list.php");
    exit();
}

// Check permissions
$canApprove = false;
$approvalField = '';
$approvalDateField = '';

if ($userRole == 'coach' && $athlete['coachID'] == $userName) {
    $canApprove = true;
    $approvalField = 'coachApproved';
    $approvalDateField = 'coachApprovalDate';
} elseif ($userRole == 'dean' && $athlete['deanID'] == $userName) {
    $canApprove = true;
    $approvalField = 'deanApproved';
    $approvalDateField = 'deanApprovalDate';
} elseif ($userRole == 'admin') {
    $canApprove = true;
    $approvalField = 'adminApproved';
    $approvalDateField = 'adminApprovalDate';
}

if (!$canApprove) {
    $error = "You don't have permission to approve this athlete profile.";
}

// Handle approval/disapproval
if ($_SERVER["REQUEST_METHOD"] == "POST" && $canApprove) {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if (in_array($action, ['Approved', 'Disapproved'])) {
        $currentDate = date('Y-m-d H:i:s');
        
        $updateQuery = "UPDATE athletesprofile SET 
                       $approvalField = :status, $approvalDateField = :approvalDate 
                       WHERE idNum = :idNum";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':status', $action);
        $updateStmt->bindParam(':approvalDate', $currentDate);
        $updateStmt->bindParam(':idNum', $athleteID);
        
        if ($updateStmt->execute()) {
            $success = "Athlete profile has been $action successfully!";
            // Refresh athlete data
            $stmt->execute();
            $athlete = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = "Failed to update approval status.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Athlete - UC Intramurals</title>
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
            max-width: 800px;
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
        
        .profile-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .profile-info p {
            margin: 8px 0;
        }
        
        .profile-info strong {
            display: inline-block;
            width: 150px;
        }
        
        .approval-section {
            background: #fff3cd;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .approval-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        button {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        
        .btn-approve {
            background: #28a745;
            color: white;
        }
        
        .btn-approve:hover {
            background: #218838;
        }
        
        .btn-disapprove {
            background: #dc3545;
            color: white;
        }
        
        .btn-disapprove:hover {
            background: #c82333;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
            text-decoration: none;
            display: inline-block;
            padding: 12px 30px;
            border-radius: 5px;
        }
        
        .back-link {
            margin-top: 20px;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
        
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
        }
        
        .status-pending {
            background: #ffc107;
            color: #000;
        }
        
        .status-approved {
            background: #28a745;
            color: white;
        }
        
        .status-disapproved {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Approve Athlete Profile</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <div class="profile-info">
            <h3>Athlete Information</h3>
            <p><strong>ID Number:</strong> <?php echo htmlspecialchars($athlete['idNum']); ?></p>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($athlete['firstName'] . ' ' . ($athlete['middleInit'] ?? '') . ' ' . $athlete['lastName']); ?></p>
            <p><strong>Event:</strong> <?php echo htmlspecialchars($athlete['category'] . ' - ' . $athlete['eventName']); ?></p>
            <p><strong>Department:</strong> <?php echo htmlspecialchars($athlete['deptName'] ?? 'N/A'); ?></p>
            <p><strong>Course:</strong> <?php echo htmlspecialchars($athlete['course']); ?></p>
            <p><strong>Year Level:</strong> <?php echo htmlspecialchars($athlete['year']); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($athlete['gender']); ?></p>
            <p><strong>Birthdate:</strong> <?php echo date('F d, Y', strtotime($athlete['birthdate'])); ?></p>
            <p><strong>Contact:</strong> <?php echo htmlspecialchars($athlete['contactNo']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($athlete['address']); ?></p>
            <p><strong>Coach:</strong> <?php echo htmlspecialchars($athlete['coachFName'] . ' ' . $athlete['coachLName']); ?></p>
            <p><strong>Dean:</strong> <?php echo htmlspecialchars($athlete['deanFName'] . ' ' . $athlete['deanLName']); ?></p>
        </div>
        
        <div class="approval-section">
            <h3>Current Approval Status</h3>
            <p><strong>Coach Approval:</strong> 
                <span class="status status-<?php echo strtolower($athlete['coachApproved']); ?>">
                    <?php echo htmlspecialchars($athlete['coachApproved']); ?>
                </span>
                <?php if ($athlete['coachApprovalDate']): ?>
                    <br><small>Date: <?php echo date('M d, Y h:i A', strtotime($athlete['coachApprovalDate'])); ?></small>
                <?php endif; ?>
            </p>
            <p><strong>Dean Approval:</strong> 
                <span class="status status-<?php echo strtolower($athlete['deanApproved']); ?>">
                    <?php echo htmlspecialchars($athlete['deanApproved']); ?>
                </span>
                <?php if ($athlete['deanApprovalDate']): ?>
                    <br><small>Date: <?php echo date('M d, Y h:i A', strtotime($athlete['deanApprovalDate'])); ?></small>
                <?php endif; ?>
            </p>
            <p><strong>Admin Approval:</strong> 
                <span class="status status-<?php echo strtolower($athlete['adminApproved']); ?>">
                    <?php echo htmlspecialchars($athlete['adminApproved']); ?>
                </span>
                <?php if ($athlete['adminApprovalDate']): ?>
                    <br><small>Date: <?php echo date('M d, Y h:i A', strtotime($athlete['adminApprovalDate'])); ?></small>
                <?php endif; ?>
            </p>
        </div>
        
        <?php if ($canApprove): ?>
        <div class="approval-section">
            <h3>Your Action (as <?php echo htmlspecialchars(ucfirst($userRole)); ?>)</h3>
            <p>Current Status: <strong><?php echo htmlspecialchars($athlete[$approvalField]); ?></strong></p>
            
            <form method="POST" action="">
                <div class="approval-buttons">
                    <button type="submit" name="action" value="Approved" class="btn-approve">
                        ✅ Approve
                    </button>
                    <button type="submit" name="action" value="Disapproved" class="btn-disapprove">
                        ❌ Disapprove
                    </button>
                    <a href="athlete_list.php" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="athlete_list.php">← Back to Athlete List</a>
        </div>
    </div>
</body>
</html>

