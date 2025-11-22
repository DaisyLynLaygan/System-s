<?php
require_once 'config.php';

// Get filter value
$filterEvent = isset($_GET['event']) ? $_GET['event'] : '';

// Get all events for filter dropdown
$events_result = $conn->query("SELECT * FROM events ORDER BY evCode");
$events = [];
while ($row = $events_result->fetch_assoc()) {
    $events[] = $row;
}

// Get registration data based on filter
$registrations = [];
$summary = null;

if ($filterEvent) {
    // Get registrations filtered by event
    $stmt = $conn->prepare("SELECT r.*, p.partFName, p.partLName, e.evName, e.evRFee, p.partDRate 
                           FROM registration r 
                           JOIN participants p ON r.partID = p.partID 
                           JOIN events e ON p.evCode = e.evCode 
                           WHERE e.evCode = ? 
                           ORDER BY r.regDate DESC");
    $stmt->bind_param("i", $filterEvent);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $registrations[] = $row;
    }
    $stmt->close();
    
    // Calculate aggregates
    if (!empty($registrations)) {
        $count = count($registrations);
        $totalPaid = 0;
        $evRFee = $registrations[0]['evRFee']; // Get event fee from first record
        
        foreach ($registrations as $reg) {
            $totalPaid += $reg['regFPaid'];
        }
        
        $totalDiscounts = ($count * $evRFee) - $totalPaid;
        
        $summary = [
            'count' => $count,
            'totalPaid' => $totalPaid,
            'evRFee' => $evRFee,
            'totalDiscounts' => $totalDiscounts,
            'evName' => $registrations[0]['evName']
        ];
    }
} else {
    // Get all registrations if no filter
    $result = $conn->query("SELECT r.*, p.partFName, p.partLName, e.evName, e.evRFee, p.partDRate 
                           FROM registration r 
                           JOIN participants p ON r.partID = p.partID 
                           LEFT JOIN events e ON p.evCode = e.evCode 
                           ORDER BY r.regDate DESC");
    while ($row = $result->fetch_assoc()) {
        $registrations[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Registration Monitoring</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .nav { margin-bottom: 20px; }
        .nav a { color: #667eea; text-decoration: none; padding: 10px 15px; background: #f0f0f0; border-radius: 5px; display: inline-block; margin-right: 10px; }
        .nav a:hover { background: #667eea; color: white; }
        .filter-section { background: #f9f9f9; padding: 20px; border-radius: 5px; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group select { width: 100%; max-width: 400px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-primary { background: #667eea; color: white; }
        .btn:hover { opacity: 0.9; }
        .summary-box { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 5px; margin-bottom: 30px; }
        .summary-box h2 { margin-bottom: 15px; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .summary-item { background: rgba(255,255,255,0.2); padding: 15px; border-radius: 5px; }
        .summary-item strong { display: block; font-size: 1.2em; margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .no-data { text-align: center; padding: 40px; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Events Registration Monitoring</h1>
        <div class="nav">
            <a href="index.php">← Back to Home</a>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <h2>Filter by Event Name</h2>
            <form method="GET">
                <div class="form-group">
                    <label>Select Event:</label>
                    <select name="event" onchange="this.form.submit()">
                        <option value="">All Events</option>
                        <?php foreach ($events as $event): ?>
                            <option value="<?php echo $event['evCode']; ?>" <?php echo ($filterEvent == $event['evCode']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($event['evName']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>

        <!-- Summary Section (only shown when filtered) -->
        <?php if ($summary): ?>
        <div class="summary-box">
            <h2>Summary for: <?php echo htmlspecialchars($summary['evName']); ?></h2>
            <div class="summary-grid">
                <div class="summary-item">
                    <strong>Number of Records</strong>
                    <span><?php echo $summary['count']; ?></span>
                </div>
                <div class="summary-item">
                    <strong>Total Registration Fees Paid</strong>
                    <span>₱<?php echo number_format($summary['totalPaid'], 2); ?></span>
                </div>
                <div class="summary-item">
                    <strong>Total Amount of Discounts</strong>
                    <span>₱<?php echo number_format($summary['totalDiscounts'], 2); ?></span>
                </div>
            </div>
            <div style="margin-top: 15px; font-size: 0.9em; opacity: 0.9;">
                <strong>Calculation:</strong> (<?php echo $summary['count']; ?> × ₱<?php echo number_format($summary['evRFee'], 2); ?>) - ₱<?php echo number_format($summary['totalPaid'], 2); ?> = ₱<?php echo number_format($summary['totalDiscounts'], 2); ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Registration Records Table -->
        <h2>Registration Records</h2>
        <?php if (empty($registrations)): ?>
            <div class="no-data">
                <p>No registration records found. <?php echo $filterEvent ? 'Try selecting a different event.' : 'Please filter by an event name to view records.'; ?></p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Event's Name</th>
                        <th>Participant's Full Name</th>
                        <th>Registration Date</th>
                        <th>Registration Fee Paid</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $reg): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reg['evName'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($reg['partFName'] . ' ' . $reg['partLName']); ?></td>
                            <td><?php echo $reg['regDate']; ?></td>
                            <td>₱<?php echo number_format($reg['regFPaid'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>

