<?php
// ============================================
// EVENT LIST PAGE (READ)
// ============================================
// This page shows all events in a table
// Tournament Manager can create, edit, and delete events
// Other users can only view

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['userName'])) {
    header("Location: login.php");
    exit();
}

$userRole = $_SESSION['role'];
$isTournamentManager = ($userRole == 'tournament manager');
$isAdmin = ($userRole == 'admin');
$canManageEvents = ($isTournamentManager || $isAdmin); // Admin can also manage events

// Get all events from database with tournament manager name
$query = "SELECT e.*, tm.fName, tm.lName 
          FROM event e 
          LEFT JOIN tournamentmanager tm ON e.tournamentManager = tm.userName 
          ORDER BY e.eventID";
$stmt = $conn->prepare($query);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management - UC Intramurals</title>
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
        
        .btn-primary:hover {
            background: #5568d3;
        }
        
        .btn-edit {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            font-size: 14px;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            font-size: 14px;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 Event Management</h1>
        
        <?php if ($canManageEvents): ?>
        <div class="actions">
            <a href="event_add.php" class="btn btn-primary">➕ Add New Event</a>
        </div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>Event ID</th>
                    <th>Category</th>
                    <th>Event Name</th>
                    <th>Number of Participants</th>
                    <th>Tournament Manager</th>
                    <?php if ($canManageEvents): ?>
                    <th>Actions</th>
                    <?php endif; ?>
                </tr>
                <tr style="background: #e9ecef;">
                    <th colspan="3"></th>
                    <th style="text-align: center;">
                        <table style="width: 100%; border: none;">
                            <tr>
                                <th style="border: none; padding: 5px; background: transparent;">Men</th>
                                <th style="border: none; padding: 5px; background: transparent;">Women</th>
                            </tr>
                        </table>
                    </th>
                    <th colspan="2"></th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($events) > 0): ?>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($event['eventID']); ?></td>
                        <td><?php echo htmlspecialchars($event['category']); ?></td>
                        <td><?php echo htmlspecialchars($event['eventName']); ?></td>
                        <td style="text-align: center;">
                            <table style="width: 100%; border: none; margin: 0;">
                                <tr>
                                    <td style="border: none; padding: 5px; text-align: center;">
                                        <?php 
                                        $noOfMen = isset($event['noOfMen']) ? $event['noOfMen'] : 0;
                                        $noOfWomen = isset($event['noOfWomen']) ? $event['noOfWomen'] : 0;
                                        // If Men/Women not set, try to split total equally or show total
                                        if ($noOfMen == 0 && $noOfWomen == 0) {
                                            echo htmlspecialchars($event['noOfParticipant']);
                                        } else {
                                            echo htmlspecialchars($noOfMen);
                                        }
                                        ?>
                                    </td>
                                    <td style="border: none; padding: 5px; text-align: center;">
                                        <?php 
                                        if ($noOfMen == 0 && $noOfWomen == 0) {
                                            echo '-';
                                        } else {
                                            echo htmlspecialchars($noOfWomen);
                                        }
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td><?php echo htmlspecialchars(($event['fName'] ?? '') . ' ' . ($event['lName'] ?? 'N/A')); ?></td>
                        <?php if ($canManageEvents): ?>
                        <td>
                            <a href="event_edit.php?id=<?php echo $event['eventID']; ?>" class="btn btn-edit">✏️ Edit</a>
                            <a href="event_delete.php?id=<?php echo $event['eventID']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this event?');">🗑️ Delete</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999;">No events found.</td>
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

