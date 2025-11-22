<?php
// Attendance Monitoring by Employee Page
// This page shows attendance records for a specific employee with calculations

require_once 'config.php';

$empID = isset($_GET['empID']) ? $_GET['empID'] : '';
$employeeData = null;
$attendanceRecords = [];
$totalHours = 0;
$salary = 0;

// Fetch employee data and attendance if employee ID is provided
if ($empID) {
    // Get employee information
    $empSql = "SELECT e.*, d.depName 
               FROM Employees e 
               LEFT JOIN Departments d ON e.depCode = d.depCode 
               WHERE e.empID = $empID";
    $empResult = mysqli_query($conn, $empSql);
    $employeeData = mysqli_fetch_assoc($empResult);
    
    if ($employeeData) {
        // Get attendance records (only Active ones)
        $attSql = "SELECT * FROM Attendance 
                   WHERE empID = $empID AND attStat = 'Active' 
                   ORDER BY attDate DESC, attTimeIn DESC";
        $attResult = mysqli_query($conn, $attSql);
        
        // Calculate total hours and salary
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
        
        // Calculate salary
        $salary = $totalHours * $employeeData['empRPH'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Monitoring (By Employee)</title>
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
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        input[type="number"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            width: 200px;
        }
        .btn-search {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .employee-info {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .employee-info p {
            margin: 5px 0;
            font-size: 16px;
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
        <h1>Attendance Monitoring (By Employee)</h1>
        
        <div class="links">
            <a href="index.php">Back to Menu</a>
        </div>

        <div class="search-form">
            <form method="GET" action="">
                <div class="form-group">
                    <label for="empID">Input Employee #:</label>
                    <input type="number" id="empID" name="empID" value="<?php echo $empID; ?>" required>
                    <button type="submit" class="btn-search">Search</button>
                </div>
            </form>
        </div>

        <?php if ($employeeData): ?>
            <div class="employee-info">
                <p><strong>Name:</strong> <?php echo $employeeData['empLName'] . ', ' . $employeeData['empFName']; ?></p>
                <p><strong>Department:</strong> <?php echo $employeeData['depName']; ?></p>
            </div>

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
                        echo "<tr><td colspan='5' style='text-align:center;'>No attendance records found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <div class="summary">
                <h3>Summary</h3>
                <p><strong>Rate Per Hour:</strong> <?php echo number_format($employeeData['empRPH'], 2); ?></p>
                <p><strong>Salary:</strong> P<?php echo number_format($salary, 2); ?></p>
                <p><strong>Total Hours Worked:</strong> <?php echo number_format($totalHours, 2); ?></p>
                <p><strong>Date Generated:</strong> <?php echo date('m/d/Y'); ?></p>
            </div>
        <?php elseif ($empID): ?>
            <div style="padding: 20px; background: #f8d7da; color: #721c24; border-radius: 5px;">
                Employee not found!
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

