<?php
// ============================================
// SEARCH AND REPORT PAGE
// ============================================
// Dean can search athletes/coaches from their college
// Dean can view report of athletes and coaches with events
// Admin can view report on total participants per event per college

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['userName'])) {
    header("Location: login.php");
    exit();
}

$userRole = $_SESSION['role'];
$userName = $_SESSION['userName'];

// Only dean and admin can access
if (!in_array($userRole, ['dean', 'admin'])) {
    header("Location: index.php");
    exit();
}

$searchResults = [];
$reportData = [];
$searchTerm = '';
$searchType = 'athlete';

// Get dean's department if user is dean
$userDeptID = null;
if ($userRole == 'dean') {
    $deanQuery = "SELECT deptID FROM dean WHERE userName = :userName";
    $deanStmt = $conn->prepare($deanQuery);
    $deanStmt->bindParam(':userName', $userName);
    $deanStmt->execute();
    $deanInfo = $deanStmt->fetch(PDO::FETCH_ASSOC);
    if ($deanInfo) {
        $userDeptID = $deanInfo['deptID'];
    }
}

// Handle search
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $searchTerm = trim($_POST['searchTerm']);
    $searchType = $_POST['searchType'];
    
    if (!empty($searchTerm)) {
        if ($searchType == 'athlete') {
            // Search athletes
            if ($userRole == 'dean' && $userDeptID) {
                $query = "SELECT a.*, e.eventName, e.category, d.deptName 
                         FROM athletesprofile a
                         LEFT JOIN event e ON a.eventID = e.eventID
                         LEFT JOIN department d ON a.deptID = d.deptID
                         WHERE a.deptID = :deptID 
                         AND (a.firstName LIKE :term OR a.lastName LIKE :term OR a.idNum LIKE :term)
                         ORDER BY a.lastName, a.firstName";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':deptID', $userDeptID);
            } else {
                $query = "SELECT a.*, e.eventName, e.category, d.deptName 
                         FROM athletesprofile a
                         LEFT JOIN event e ON a.eventID = e.eventID
                         LEFT JOIN department d ON a.deptID = d.deptID
                         WHERE a.firstName LIKE :term OR a.lastName LIKE :term OR a.idNum LIKE :term
                         ORDER BY a.lastName, a.firstName";
                $stmt = $conn->prepare($query);
            }
            $searchPattern = "%$searchTerm%";
            $stmt->bindParam(':term', $searchPattern);
            $stmt->execute();
            $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            // Search coaches
            if ($userRole == 'dean' && $userDeptID) {
                $query = "SELECT c.*, d.deptName 
                         FROM coach c
                         LEFT JOIN department d ON c.deptID = d.deptID
                         WHERE c.deptID = :deptID 
                         AND (c.fName LIKE :term OR c.lName LIKE :term OR c.userName LIKE :term)
                         ORDER BY c.lName, c.fName";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':deptID', $userDeptID);
            } else {
                $query = "SELECT c.*, d.deptName 
                         FROM coach c
                         LEFT JOIN department d ON c.deptID = d.deptID
                         WHERE c.fName LIKE :term OR c.lName LIKE :term OR c.userName LIKE :term
                         ORDER BY c.lName, c.fName";
                $stmt = $conn->prepare($query);
            }
            $searchPattern = "%$searchTerm%";
            $stmt->bindParam(':term', $searchPattern);
            $stmt->execute();
            $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}

// Get report data
if ($userRole == 'dean' && $userDeptID) {
    // Dean report: athletes and coaches with events
    $reportQuery = "SELECT a.*, e.eventName, e.category, d.deptName, c.fName as coachFName, c.lName as coachLName
                    FROM athletesprofile a
                    LEFT JOIN event e ON a.eventID = e.eventID
                    LEFT JOIN department d ON a.deptID = d.deptID
                    LEFT JOIN coach c ON a.coachID = c.userName
                    WHERE a.deptID = :deptID
                    ORDER BY e.category, e.eventName, a.lastName";
    $reportStmt = $conn->prepare($reportQuery);
    $reportStmt->bindParam(':deptID', $userDeptID);
    $reportStmt->execute();
    $reportData = $reportStmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($userRole == 'admin') {
    // Admin report: total participants per event per college
    $reportQuery = "SELECT d.deptName, e.eventName, e.category, 
                    COUNT(a.idNum) as totalParticipants,
                    SUM(CASE WHEN a.gender = 'Male' THEN 1 ELSE 0 END) as maleCount,
                    SUM(CASE WHEN a.gender = 'Female' THEN 1 ELSE 0 END) as femaleCount
                    FROM athletesprofile a
                    RIGHT JOIN event e ON a.eventID = e.eventID
                    LEFT JOIN department d ON a.deptID = d.deptID
                    GROUP BY d.deptID, e.eventID, d.deptName, e.eventName, e.category
                    ORDER BY e.category, e.eventName, d.deptName";
    $reportStmt = $conn->prepare($reportQuery);
    $reportStmt->execute();
    $reportData = $reportStmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search and Report - UC Intramurals</title>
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
        
        h2 {
            color: #555;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        
        .search-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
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
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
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
        
        .back-link {
            margin-top: 20px;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
        
        .total-row {
            background: #e9ecef;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Search and Report</h1>
        
        <?php if ($userRole == 'dean'): ?>
        <!-- Dean Search Section -->
        <div class="search-section">
            <h2>Search</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Search Type:</label>
                    <select name="searchType" required>
                        <option value="athlete" <?php echo $searchType == 'athlete' ? 'selected' : ''; ?>>Athlete</option>
                        <option value="coach" <?php echo $searchType == 'coach' ? 'selected' : ''; ?>>Coach</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Search Term (Name or ID Number):</label>
                    <input type="text" name="searchTerm" value="<?php echo htmlspecialchars($searchTerm); ?>" placeholder="Enter name or ID number">
                </div>
                <button type="submit" name="search">🔍 Search</button>
            </form>
        </div>
        
        <?php if (count($searchResults) > 0): ?>
        <h2>Search Results</h2>
        <table>
            <thead>
                <tr>
                    <?php if ($searchType == 'athlete'): ?>
                    <th>ID Number</th>
                    <th>Name</th>
                    <th>Event</th>
                    <th>Department</th>
                    <th>Course/Year</th>
                    <?php else: ?>
                    <th>ID Number</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Department</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($searchResults as $result): ?>
                <tr>
                    <td><?php echo htmlspecialchars($result['idNum'] ?? $result['userName']); ?></td>
                    <?php if ($searchType == 'athlete'): ?>
                    <td><?php echo htmlspecialchars($result['firstName'] . ' ' . $result['lastName']); ?></td>
                    <td><?php echo htmlspecialchars($result['category'] . ' - ' . $result['eventName']); ?></td>
                    <td><?php echo htmlspecialchars($result['deptName'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($result['course'] . ' - Year ' . $result['year']); ?></td>
                    <?php else: ?>
                    <td><?php echo htmlspecialchars($result['fName'] . ' ' . $result['lName']); ?></td>
                    <td><?php echo htmlspecialchars($result['mobile']); ?></td>
                    <td><?php echo htmlspecialchars($result['deptName'] ?? 'N/A'); ?></td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])): ?>
        <p style="color: #999; padding: 20px;">No results found.</p>
        <?php endif; ?>
        
        <!-- Dean Report Section -->
        <h2>Report: Athletes and Coaches with Events</h2>
        <?php if (count($reportData) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Event</th>
                    <th>Department</th>
                    <th>Course/Year</th>
                    <th>Coach</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reportData as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['firstName'] . ' ' . $row['lastName']); ?></td>
                    <td><?php echo htmlspecialchars($row['category'] . ' - ' . $row['eventName']); ?></td>
                    <td><?php echo htmlspecialchars($row['deptName'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row['course'] . ' - Year ' . $row['year']); ?></td>
                    <td><?php echo htmlspecialchars($row['coachFName'] . ' ' . $row['coachLName']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="color: #999; padding: 20px;">No data available.</p>
        <?php endif; ?>
        
        <?php elseif ($userRole == 'admin'): ?>
        <!-- Admin Report Section -->
        <h2>Report: Total Participants per Event per College</h2>
        <?php if (count($reportData) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>College/Department</th>
                    <th>Total Participants</th>
                    <th>Men</th>
                    <th>Women</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $currentEvent = '';
                $eventTotal = 0;
                $eventMen = 0;
                $eventWomen = 0;
                $grandTotal = 0;
                $grandMen = 0;
                $grandWomen = 0;
                
                foreach ($reportData as $index => $row): 
                    $eventKey = $row['category'] . ' - ' . $row['eventName'];
                    
                    // If new event, show previous event total
                    if ($currentEvent != '' && $currentEvent != $eventKey): ?>
                    <tr class="total-row">
                        <td colspan="2"><strong>Subtotal for <?php echo htmlspecialchars($currentEvent); ?>:</strong></td>
                        <td><strong><?php echo $eventTotal; ?></strong></td>
                        <td><strong><?php echo $eventMen; ?></strong></td>
                        <td><strong><?php echo $eventWomen; ?></strong></td>
                    </tr>
                    <?php 
                        $eventTotal = 0;
                        $eventMen = 0;
                        $eventWomen = 0;
                    endif;
                    
                    $currentEvent = $eventKey;
                    $eventTotal += $row['totalParticipants'];
                    $eventMen += $row['maleCount'];
                    $eventWomen += $row['femaleCount'];
                    $grandTotal += $row['totalParticipants'];
                    $grandMen += $row['maleCount'];
                    $grandWomen += $row['femaleCount'];
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['category'] . ' - ' . $row['eventName']); ?></td>
                    <td><?php echo htmlspecialchars($row['deptName'] ?? 'N/A'); ?></td>
                    <td><?php echo $row['totalParticipants']; ?></td>
                    <td><?php echo $row['maleCount']; ?></td>
                    <td><?php echo $row['femaleCount']; ?></td>
                </tr>
                <?php 
                    // Show subtotal for last event
                    if ($index == count($reportData) - 1): ?>
                    <tr class="total-row">
                        <td colspan="2"><strong>Subtotal for <?php echo htmlspecialchars($currentEvent); ?>:</strong></td>
                        <td><strong><?php echo $eventTotal; ?></strong></td>
                        <td><strong><?php echo $eventMen; ?></strong></td>
                        <td><strong><?php echo $eventWomen; ?></strong></td>
                    </tr>
                <?php endif; endforeach; ?>
                <tr class="total-row" style="background: #667eea; color: white;">
                    <td colspan="2"><strong>GRAND TOTAL:</strong></td>
                    <td><strong><?php echo $grandTotal; ?></strong></td>
                    <td><strong><?php echo $grandMen; ?></strong></td>
                    <td><strong><?php echo $grandWomen; ?></strong></td>
                </tr>
            </tbody>
        </table>
        <?php else: ?>
        <p style="color: #999; padding: 20px;">No data available.</p>
        <?php endif; ?>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="index.php">← Back to Menu</a>
        </div>
    </div>
</body>
</html>

