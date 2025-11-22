<?php
// ============================================
// SCHEDULE LIST PAGE (READ)
// ============================================
// This page shows all schedules grouped by date
// Admin can create, update, and view schedules

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['userName'])) {
    header("Location: login.php");
    exit();
}

$userRole = $_SESSION['role'];
$isAdmin = ($userRole == 'admin');

// Get all schedules with event information
$query = "SELECT s.*, e.eventName, e.category 
          FROM schedule s 
          LEFT JOIN event e ON s.eventID = e.eventID 
          ORDER BY s.scheduleDate, s.scheduleTime";
$stmt = $conn->prepare($query);
$stmt->execute();
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group schedules by date
$schedulesByDate = [];
foreach ($schedules as $schedule) {
    $date = $schedule['scheduleDate'];
    if (!isset($schedulesByDate[$date])) {
        $schedulesByDate[$date] = [];
    }
    $schedulesByDate[$date][] = $schedule;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Management - UC Intramurals</title>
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
            max-width: 1200px;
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
        
        .actions {
            margin-bottom: 20px;
        }
        
        .btn {
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-right: 10px;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-edit {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            font-size: 14px;
        }
        
        .day-section {
            margin-bottom: 30px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
        }
        
        .day-header {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 18px;
            font-weight: bold;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>📅 Schedule Management</h1>
        
        <?php if ($isAdmin): ?>
        <div class="actions">
            <a href="schedule_add.php" class="btn btn-primary">➕ Add New Schedule</a>
        </div>
        <?php endif; ?>
        
        <?php if (count($schedulesByDate) > 0): ?>
            <?php foreach ($schedulesByDate as $date => $daySchedules): ?>
            <div class="day-section">
                <div class="day-header">
                    <?php 
                    $dateObj = new DateTime($date);
                    $dayName = $dateObj->format('l');
                    echo "DAY - " . $dateObj->format('F d, Y') . " ($dayName)";
                    ?>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Event</th>
                            <th>In-Charge</th>
                            <th>SBN/UCCP</th>
                            <?php if ($isAdmin): ?>
                            <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daySchedules as $schedule): ?>
                        <tr>
                            <td>
                                <?php 
                                $time = date('h:i A', strtotime($schedule['scheduleTime']));
                                echo $time;
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($schedule['category'] . ' - ' . $schedule['eventName']); ?></td>
                            <td><?php echo htmlspecialchars($schedule['inCharge']); ?></td>
                            <td><?php echo htmlspecialchars($schedule['sbnUccp'] ?? 'N/A'); ?></td>
                            <?php if ($isAdmin): ?>
                            <td>
                                <a href="schedule_edit.php?id=<?php echo $schedule['scheduleID']; ?>" class="btn btn-edit">✏️ Edit</a>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; color: #999; padding: 40px;">No schedules found.</p>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="index.php">← Back to Menu</a>
        </div>
    </div>
</body>
</html>

