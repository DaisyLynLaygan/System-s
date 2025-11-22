<?php
// ============================================
// ATHLETE LIST PAGE (READ)
// ============================================
// This page shows all athlete profiles with approval status

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['userName'])) {
    header("Location: login.php");
    exit();
}

$userRole = $_SESSION['role'];
$userName = $_SESSION['userName'];

// Build query based on role
if ($userRole == 'coach') {
    // Coach can only see athletes assigned to them
    $query = "SELECT a.*, e.eventName, e.category, d.deptName, c.fName as coachFName, c.lName as coachLName,
              dean.fName as deanFName, dean.lName as deanLName
              FROM athletesprofile a
              LEFT JOIN event e ON a.eventID = e.eventID
              LEFT JOIN department d ON a.deptID = d.deptID
              LEFT JOIN coach c ON a.coachID = c.userName
              LEFT JOIN dean ON a.deanID = dean.userName
              WHERE a.coachID = :userName
              ORDER BY a.lastName, a.firstName";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':userName', $userName);
} elseif ($userRole == 'dean') {
    // Dean can only see athletes from their department
    $query = "SELECT a.*, e.eventName, e.category, d.deptName, c.fName as coachFName, c.lName as coachLName,
              dean.fName as deanFName, dean.lName as deanLName
              FROM athletesprofile a
              LEFT JOIN event e ON a.eventID = e.eventID
              LEFT JOIN department d ON a.deptID = d.deptID
              LEFT JOIN coach c ON a.coachID = c.userName
              LEFT JOIN dean ON a.deanID = dean.userName
              WHERE a.deanID = :userName
              ORDER BY a.lastName, a.firstName";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':userName', $userName);
} else {
    // Admin and others can see all
    $query = "SELECT a.*, e.eventName, e.category, d.deptName, c.fName as coachFName, c.lName as coachLName,
              dean.fName as deanFName, dean.lName as deanLName
              FROM athletesprofile a
              LEFT JOIN event e ON a.eventID = e.eventID
              LEFT JOIN department d ON a.deptID = d.deptID
              LEFT JOIN coach c ON a.coachID = c.userName
              LEFT JOIN dean ON a.deanID = dean.userName
              ORDER BY a.lastName, a.firstName";
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$athletes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Athlete Profiles - UC Intramurals</title>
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
            max-width: 1400px;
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
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        
        tr:hover {
            background: #f5f5f5;
        }
        
        .status-pending {
            color: #ffc107;
            font-weight: bold;
        }
        
        .status-approved {
            color: #28a745;
            font-weight: bold;
        }
        
        .status-disapproved {
            color: #dc3545;
            font-weight: bold;
        }
        
        .back-link {
            margin-top: 20px;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
        
        .btn-approve {
            background: #667eea;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 14px;
            display: inline-block;
        }
        
        .btn-approve:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏃 Athlete Profiles</h1>
        
        <table>
            <thead>
                <tr>
                    <th>ID Number</th>
                    <th>Name</th>
                    <th>Event</th>
                    <th>Department</th>
                    <th>Course/Year</th>
                    <th>Coach Approval</th>
                    <th>Dean Approval</th>
                    <th>Admin Approval</th>
                    <?php if (in_array($userRole, ['coach', 'dean', 'admin'])): ?>
                    <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (count($athletes) > 0): ?>
                    <?php foreach ($athletes as $athlete): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($athlete['idNum']); ?></td>
                        <td><?php echo htmlspecialchars($athlete['firstName'] . ' ' . ($athlete['middleInit'] ?? '') . ' ' . $athlete['lastName']); ?></td>
                        <td><?php echo htmlspecialchars($athlete['category'] . ' - ' . $athlete['eventName']); ?></td>
                        <td><?php echo htmlspecialchars($athlete['deptName'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($athlete['course'] . ' - Year ' . $athlete['year']); ?></td>
                        <td class="status-<?php echo strtolower($athlete['coachApproved']); ?>">
                            <?php echo htmlspecialchars($athlete['coachApproved']); ?>
                            <?php if ($athlete['coachApprovalDate']): ?>
                                <br><small><?php echo date('M d, Y h:i A', strtotime($athlete['coachApprovalDate'])); ?></small>
                            <?php endif; ?>
                        </td>
                        <td class="status-<?php echo strtolower($athlete['deanApproved']); ?>">
                            <?php echo htmlspecialchars($athlete['deanApproved']); ?>
                            <?php if ($athlete['deanApprovalDate']): ?>
                                <br><small><?php echo date('M d, Y h:i A', strtotime($athlete['deanApprovalDate'])); ?></small>
                            <?php endif; ?>
                        </td>
                        <td class="status-<?php echo strtolower($athlete['adminApproved']); ?>">
                            <?php echo htmlspecialchars($athlete['adminApproved']); ?>
                            <?php if ($athlete['adminApprovalDate']): ?>
                                <br><small><?php echo date('M d, Y h:i A', strtotime($athlete['adminApprovalDate'])); ?></small>
                            <?php endif; ?>
                        </td>
                        <?php if (in_array($userRole, ['coach', 'dean', 'admin'])): ?>
                        <td>
                            <a href="athlete_approval.php?id=<?php echo htmlspecialchars($athlete['idNum']); ?>" 
                               style="background: #667eea; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 14px;">
                                ✅ Approve
                            </a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo in_array($userRole, ['coach', 'dean', 'admin']) ? '9' : '8'; ?>" style="text-align: center; color: #999;">No athlete profiles found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="back-link">
            <a href="index.php">← Back to Menu</a>
        </div>
    </div>
</body>
</html>

