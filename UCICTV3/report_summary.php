<?php
/**
 * Admin Summary Report
 * Only accessible by admins
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Get all campuses
$campuses = ['Main', 'Banilad', 'LM', 'Pardo'];

// Calculate summary for each campus
$summary = [];
$grandTotalRegistered = 0;
$grandTotalAttended = 0;
$grandTotalCollection = 0;

foreach ($campuses as $campus) {
    $stmt = $conn->prepare("SELECT COUNT(*) as registered, 
                           SUM(CASE WHEN attended = 'Yes' THEN 1 ELSE 0 END) as attended,
                           SUM(amountPaid) as totalCollection
                           FROM registration WHERE campus = ?");
    $stmt->execute([$campus]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $summary[$campus] = [
        'registered' => $result['registered'] ?? 0,
        'attended' => $result['attended'] ?? 0,
        'totalCollection' => $result['totalCollection'] ?? 0
    ];
    
    $grandTotalRegistered += $summary[$campus]['registered'];
    $grandTotalAttended += $summary[$campus]['attended'];
    $grandTotalCollection += $summary[$campus]['totalCollection'];
}

$dateGenerated = date('m/d/Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summary Report (Admin) - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Summary Report (All Campuses) | <a href="admin_dashboard.php" class="back-button">Back to Menu</a></h1>
        
        <h2>Summary Report</h2>
        <table>
            <thead>
                <tr>
                    <th>Campus</th>
                    <th>Registered</th>
                    <th>Attended</th>
                    <th>Total Collection</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($campuses as $campus): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($campus); ?></td>
                        <td><?php echo $summary[$campus]['registered']; ?></td>
                        <td><?php echo $summary[$campus]['attended']; ?></td>
                        <td><?php echo number_format($summary[$campus]['totalCollection'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="font-weight: bold; background-color: #e8f5e9;">
                    <td>TOTALS</td>
                    <td><?php echo $grandTotalRegistered; ?></td>
                    <td><?php echo $grandTotalAttended; ?></td>
                    <td><?php echo number_format($grandTotalCollection, 2); ?></td>
                </tr>
            </tbody>
        </table>
        
        <div class="summary-box">
            <p>Date Generated: <?php echo $dateGenerated; ?></p>
        </div>
    </div>
</body>
</html>
