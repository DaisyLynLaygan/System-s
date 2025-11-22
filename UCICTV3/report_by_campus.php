<?php
/**
 * Admin Report By Campus
 * Only accessible by admins
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Get selected campuses from POST or default to all
$selectedCampuses = isset($_POST['campuses']) ? $_POST['campuses'] : ['Main', 'Banilad', 'LM', 'Pardo'];
$showReport = isset($_POST['generate']);

$registrations = [];
$totalCollection = 0;
$numAttendees = 0;

if ($showReport && !empty($selectedCampuses)) {
    // Build query for selected campuses
    $placeholders = str_repeat('?,', count($selectedCampuses) - 1) . '?';
    $stmt = $conn->prepare("SELECT * FROM registration WHERE campus IN ($placeholders) ORDER BY campus, studLName, studFName");
    $stmt->execute($selectedCampuses);
    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate totals
    foreach ($registrations as $reg) {
        $totalCollection += $reg['amountPaid'];
        if ($reg['attended'] == 'Yes') {
            $numAttendees++;
        }
    }
}

$dateGenerated = date('m/d/Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report By Campus (Admin) - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Set filters here: | <a href="admin_dashboard.php" class="back-button">Back to Menu</a></h1>
        
        <form method="POST" action="report_by_campus.php">
            <div class="filter-section">
                <label>
                    <input type="checkbox" name="campuses[]" value="Main" <?php echo in_array('Main', $selectedCampuses) ? 'checked' : ''; ?>>
                    Main
                </label>
                <label>
                    <input type="checkbox" name="campuses[]" value="Banilad" <?php echo in_array('Banilad', $selectedCampuses) ? 'checked' : ''; ?>>
                    Banilad
                </label>
                <label>
                    <input type="checkbox" name="campuses[]" value="LM" <?php echo in_array('LM', $selectedCampuses) ? 'checked' : ''; ?>>
                    LM
                </label>
                <label>
                    <input type="checkbox" name="campuses[]" value="Pardo" <?php echo in_array('Pardo', $selectedCampuses) ? 'checked' : ''; ?>>
                    Pardo
                </label>
            </div>
            
            <button type="submit" name="generate" class="btn btn-primary">Generate Report</button>
        </form>
        
        <?php if ($showReport && !empty($registrations)): ?>
            <h2>Registration Report</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID#</th>
                        <th>Name</th>
                        <th>Campus</th>
                        <th>Amount</th>
                        <th>Attended</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $reg): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reg['idNum']); ?></td>
                            <td><?php echo htmlspecialchars($reg['studLName'] . ', ' . $reg['studFName']); ?></td>
                            <td><?php echo htmlspecialchars($reg['campus']); ?></td>
                            <td><?php echo number_format($reg['amountPaid'], 2); ?></td>
                            <td><?php echo htmlspecialchars($reg['attended']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="summary-box">
                <p># of Registrants: <?php echo count($registrations); ?> | Total Collection: <?php echo number_format($totalCollection, 2); ?></p>
                <p># of Attendees: <?php echo $numAttendees; ?> | Date Generated: <?php echo $dateGenerated; ?></p>
            </div>
        <?php elseif ($showReport && empty($registrations)): ?>
            <div class="alert alert-info">
                No registrations found for selected campuses.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
