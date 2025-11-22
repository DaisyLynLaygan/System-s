<?php
// Attendance Monitoring by Date Range Page
// This page shows attendance records within a date range with calculations

require_once 'config.php';

$dateFrom = isset($_GET['dateFrom']) ? $_GET['dateFrom'] : '';
$dateTo = isset($_GET['dateTo']) ? $_GET['dateTo'] : '';
$attendanceRecords = [];
$totalHours = 0;

// Fetch attendance records if dates are provided
if ($dateFrom && $dateTo) {
    // Get attendance records within date range (only Active ones)
    $attSql = "SELECT a.*, e.empFName, e.empLName 
               FROM Attendance a 
               LEFT JOIN Employees e ON a.empID = e.empID 
               WHERE a.attDate BETWEEN '$dateFrom' AND '$dateTo' AND a.attStat = 'Active' 
               ORDER BY a.attDate DESC, a.attTimeIn DESC";
    $attResult = mysqli_query($conn, $attSql);
    
    // Calculate total hours
    while ($record = mysqli_fetch_assoc($attResult)) {
        if ($record['attTimeOut']) {
            $timeIn = strtotime($record['attTimeIn']);
            $timeOut = strtotime($record['attTimeOut']);
            $hours = ($timeOut - $timeIn) / 3600; // Convert seconds to hours
            $totalHours += $hours;
            $record['totalHours'] = number_format($hours, 2);
        } else {
            $record['totalHours'] = 'N/A';
        }
        $attendanceRecords[] = $record;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Monitoring (Date Range)</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        .links {
            margin-bottom: 20px;
        }
        .links a {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .links a:hover {
            background: #5568d3;
        }
        .search-form {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .form-group {
            margin-bottom: 15px;
            display: inline-block;
            margin-right: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        input[type="date"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn-search {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 25px;
            vertical-align: bottom;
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
            background: #667eea;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .summary {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .summary h3 {
            margin-bottom: 15px;
            color: #333;
        }
        .summary p {
            margin: 8px 0;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Attendance Monitoring (Date Range)</h1>
        
        <div class="links">
            <a href="index.php">Back to Menu</a>
        </div>

        <div class="search-form">
            <form method="GET" action="">
                <div class="form-group">
                    <label for="dateFrom">Date From:</label>
                    <input type="date" id="dateFrom" name="dateFrom" value="<?php echo $dateFrom; ?>" required>
                </div>
                <div class="form-group">
                    <label for="dateTo">Date To:</label>
                    <input type="date" id="dateTo" name="dateTo" value="<?php echo $dateTo; ?>" required>
                </div>
                <button type="submit" class="btn-search">Search</button>
            </form>
        </div>

        <?php if ($dateFrom && $dateTo): ?>
            <h3 style="margin-bottom: 15px;">Attendance Records (<?php echo date('m/d/Y', strtotime($dateFrom)); ?> to <?php echo date('m/d/Y', strtotime($dateTo)); ?>)</h3>

            <table>
                <thead>
                    <tr>
                        <th>Record #</th>
                        <th>Emp. ID</th>
                        <th>Date/Time In</th>
                        <th>Date/Time Out</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (count($attendanceRecords) > 0) {
                        foreach ($attendanceRecords as $record) {
                            $timeIn = date('m/d/y g:iA', strtotime($record['attTimeIn']));
                            $timeOut = $record['attTimeOut'] ? date('m/d/y g:iA', strtotime($record['attTimeOut'])) : 'N/A';
                            
                            echo "<tr>";
                            echo "<td>" . $record['attRN'] . "</td>";
                            echo "<td>" . $record['empID'] . "</td>";
                            echo "<td>" . $timeIn . "</td>";
                            echo "<td>" . $timeOut . "</td>";
                            echo "<td>" . $record['totalHours'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No attendance records found for the selected date range</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <div class="summary">
                <h3>Summary</h3>
                <p><strong>Date Generated:</strong> <?php echo date('m/d/Y'); ?></p>
                <p><strong>Total:</strong> <?php echo number_format($totalHours, 2); ?> hours</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

