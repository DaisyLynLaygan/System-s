<?php
// ============================================
// ATHLETE PROFILE PAGE (CREATE/UPDATE)
// ============================================
// This page allows students (athletes) to fill-up and submit their profile

require_once 'config.php';

// Check if user is logged in and is an athlete
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'athlete') {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";
$userName = $_SESSION['userName'];

// Check if profile already exists
$checkQuery = "SELECT * FROM athletesprofile WHERE idNum = :idNum";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->bindParam(':idNum', $userName);
$checkStmt->execute();
$existingProfile = $checkStmt->fetch(PDO::FETCH_ASSOC);

// Get dropdown data
$eventQuery = "SELECT eventID, eventName, category FROM event ORDER BY category, eventName";
$eventStmt = $conn->prepare($eventQuery);
$eventStmt->execute();
$events = $eventStmt->fetchAll(PDO::FETCH_ASSOC);

$deptQuery = "SELECT deptID, deptName FROM department ORDER BY deptName";
$deptStmt = $conn->prepare($deptQuery);
$deptStmt->execute();
$departments = $deptStmt->fetchAll(PDO::FETCH_ASSOC);

$coachQuery = "SELECT userName, fName, lName FROM coach ORDER BY lName, fName";
$coachStmt = $conn->prepare($coachQuery);
$coachStmt->execute();
$coaches = $coachStmt->fetchAll(PDO::FETCH_ASSOC);

$deanQuery = "SELECT userName, fName, lName FROM dean ORDER BY lName, fName";
$deanStmt = $conn->prepare($deanQuery);
$deanStmt->execute();
$deans = $deanStmt->fetchAll(PDO::FETCH_ASSOC);

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $eventID = intval($_POST['eventID']);
    $deptID = intval($_POST['deptID']);
    $lastName = trim($_POST['lastName']);
    $firstName = trim($_POST['firstName']);
    $middleInit = trim($_POST['middleInit']);
    $course = trim($_POST['course']);
    $year = intval($_POST['year']);
    $civilStatus = $_POST['civilStatus'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $contactNo = trim($_POST['contactNo']);
    $address = trim($_POST['address']);
    $coachID = trim($_POST['coachID']);
    $deanID = trim($_POST['deanID']);
    
    // Validate input
    if (empty($lastName) || empty($firstName) || empty($course) || $year <= 0 || 
        empty($birthdate) || empty($contactNo) || empty($address) || 
        empty($coachID) || empty($deanID) || $eventID <= 0 || $deptID <= 0) {
        $error = "All required fields must be filled!";
    } else {
        if ($existingProfile) {
            // Update existing profile
            $updateQuery = "UPDATE athletesprofile SET 
                           eventID = :eventID, deptID = :deptID, lastName = :lastName, 
                           firstName = :firstName, middleInit = :middleInit, course = :course, 
                           year = :year, civilStatus = :civilStatus, gender = :gender, 
                           birthdate = :birthdate, contactNo = :contactNo, address = :address, 
                           coachID = :coachID, deanID = :deanID,
                           coachApproved = 'Pending', deanApproved = 'Pending', adminApproved = 'Pending',
                           coachApprovalDate = NULL, deanApprovalDate = NULL, adminApprovalDate = NULL
                           WHERE idNum = :idNum";
            $stmt = $conn->prepare($updateQuery);
            $stmt->bindParam(':idNum', $userName);
            $action = "updated";
        } else {
            // Insert new profile
            $updateQuery = "INSERT INTO athletesprofile 
                           (idNum, eventID, deptID, lastName, firstName, middleInit, course, year, 
                            civilStatus, gender, birthdate, contactNo, address, coachID, deanID) 
                           VALUES 
                           (:idNum, :eventID, :deptID, :lastName, :firstName, :middleInit, :course, :year, 
                            :civilStatus, :gender, :birthdate, :contactNo, :address, :coachID, :deanID)";
            $stmt = $conn->prepare($updateQuery);
            $action = "submitted";
        }
        
        $stmt->bindParam(':eventID', $eventID);
        $stmt->bindParam(':deptID', $deptID);
        $stmt->bindParam(':lastName', $lastName);
        $stmt->bindParam(':firstName', $firstName);
        $stmt->bindParam(':middleInit', $middleInit);
        $stmt->bindParam(':course', $course);
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':civilStatus', $civilStatus);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':birthdate', $birthdate);
        $stmt->bindParam(':contactNo', $contactNo);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':coachID', $coachID);
        $stmt->bindParam(':deanID', $deanID);
        
        if ($stmt->execute()) {
            $success = "Profile $action successfully! Waiting for approval.";
            // Refresh profile data
            $checkStmt->execute();
            $existingProfile = $checkStmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = "Failed to save profile. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Athlete Profile - UC Intramurals</title>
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
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        textarea {
            resize: vertical;
            min-height: 80px;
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
        
        .approval-status {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .approval-status h3 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏃 Athlete Profile</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if ($existingProfile): ?>
        <div class="approval-status">
            <h3>Approval Status:</h3>
            <p><strong>Coach:</strong> <?php echo htmlspecialchars($existingProfile['coachApproved']); ?> 
            <?php if ($existingProfile['coachApprovalDate']): ?>
                (<?php echo date('M d, Y h:i A', strtotime($existingProfile['coachApprovalDate'])); ?>)
            <?php endif; ?></p>
            <p><strong>Dean:</strong> <?php echo htmlspecialchars($existingProfile['deanApproved']); ?> 
            <?php if ($existingProfile['deanApprovalDate']): ?>
                (<?php echo date('M d, Y h:i A', strtotime($existingProfile['deanApprovalDate'])); ?>)
            <?php endif; ?></p>
            <p><strong>Admin:</strong> <?php echo htmlspecialchars($existingProfile['adminApproved']); ?> 
            <?php if ($existingProfile['adminApprovalDate']): ?>
                (<?php echo date('M d, Y h:i A', strtotime($existingProfile['adminApprovalDate'])); ?>)
            <?php endif; ?></p>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>ID Number:</label>
                <input type="text" value="<?php echo htmlspecialchars($userName); ?>" disabled>
            </div>
            
            <div class="form-group">
                <label>Event: <span style="color: red;">*</span></label>
                <select name="eventID" required>
                    <option value="">Select Event</option>
                    <?php foreach ($events as $event): ?>
                    <option value="<?php echo $event['eventID']; ?>" 
                        <?php echo ($existingProfile && $existingProfile['eventID'] == $event['eventID']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($event['category'] . ' - ' . $event['eventName']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Department: <span style="color: red;">*</span></label>
                <select name="deptID" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo $dept['deptID']; ?>" 
                        <?php echo ($existingProfile && $existingProfile['deptID'] == $dept['deptID']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($dept['deptName']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Last Name: <span style="color: red;">*</span></label>
                <input type="text" name="lastName" value="<?php echo htmlspecialchars($existingProfile['lastName'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label>First Name: <span style="color: red;">*</span></label>
                <input type="text" name="firstName" value="<?php echo htmlspecialchars($existingProfile['firstName'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Middle Initial:</label>
                <input type="text" name="middleInit" maxlength="5" value="<?php echo htmlspecialchars($existingProfile['middleInit'] ?? ''); ?>" placeholder="M.I.">
            </div>
            
            <div class="form-group">
                <label>Course: <span style="color: red;">*</span></label>
                <input type="text" name="course" value="<?php echo htmlspecialchars($existingProfile['course'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Year Level: <span style="color: red;">*</span></label>
                <input type="number" name="year" value="<?php echo htmlspecialchars($existingProfile['year'] ?? ''); ?>" required min="1" max="5">
            </div>
            
            <div class="form-group">
                <label>Civil Status: <span style="color: red;">*</span></label>
                <select name="civilStatus" required>
                    <option value="">Select Civil Status</option>
                    <option value="Single" <?php echo ($existingProfile && $existingProfile['civilStatus'] == 'Single') ? 'selected' : ''; ?>>Single</option>
                    <option value="Married" <?php echo ($existingProfile && $existingProfile['civilStatus'] == 'Married') ? 'selected' : ''; ?>>Married</option>
                    <option value="Widowed" <?php echo ($existingProfile && $existingProfile['civilStatus'] == 'Widowed') ? 'selected' : ''; ?>>Widowed</option>
                    <option value="Divorced" <?php echo ($existingProfile && $existingProfile['civilStatus'] == 'Divorced') ? 'selected' : ''; ?>>Divorced</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Gender: <span style="color: red;">*</span></label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male" <?php echo ($existingProfile && $existingProfile['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($existingProfile && $existingProfile['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo ($existingProfile && $existingProfile['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Birthdate: <span style="color: red;">*</span></label>
                <input type="date" name="birthdate" value="<?php echo htmlspecialchars($existingProfile['birthdate'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Contact Number: <span style="color: red;">*</span></label>
                <input type="text" name="contactNo" value="<?php echo htmlspecialchars($existingProfile['contactNo'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Address: <span style="color: red;">*</span></label>
                <textarea name="address" required><?php echo htmlspecialchars($existingProfile['address'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Coach: <span style="color: red;">*</span></label>
                <select name="coachID" required>
                    <option value="">Select Coach</option>
                    <?php foreach ($coaches as $coach): ?>
                    <option value="<?php echo $coach['userName']; ?>" 
                        <?php echo ($existingProfile && $existingProfile['coachID'] == $coach['userName']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($coach['fName'] . ' ' . $coach['lName']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Dean: <span style="color: red;">*</span></label>
                <select name="deanID" required>
                    <option value="">Select Dean</option>
                    <?php foreach ($deans as $dean): ?>
                    <option value="<?php echo $dean['userName']; ?>" 
                        <?php echo ($existingProfile && $existingProfile['deanID'] == $dean['userName']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($dean['fName'] . ' ' . $dean['lName']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit"><?php echo $existingProfile ? 'Update' : 'Submit'; ?> Profile</button>
            <a href="index.php" class="btn-cancel">Cancel</a>
        </form>
        
        <div class="back-link">
            <a href="index.php">← Back to Menu</a>
        </div>
    </div>
</body>
</html>

