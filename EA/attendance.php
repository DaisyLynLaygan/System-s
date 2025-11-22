<?php
// Attendance Recording Page
// This page displays all attendance records and allows recording/canceling

require_once 'config.php';

// Handle Cancel (update status to Cancelled)
if (isset($_GET['cancel'])) {
    $attRN = $_GET['cancel'];
    $sql = "UPDATE Attendance SET attStat='Cancelled' WHERE attRN = $attRN";
    if (mysqli_query($conn, $sql)) {
        header("Location: attendance.php?msg=cancelled");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch all attendance records with employee names
$sql = "SELECT a.*, e.empFName, e.empLName 
        FROM Attendance a 
        LEFT JOIN Employees e ON a.empID = e.empID 
        ORDER BY a.attRN DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Recording</title>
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
        .btn-cancel {
            padding: 5px 15px;
            text-decoration: none;
            border-radius: 3px;
            background: #dc3545;
            color: white;
        }
        .btn-cancel:hover {
            opacity: 0.8;
        }
        .cancelled {
            color: #dc3545;
            font-weight: bold;
        }
        .msg {
            padding: 10px;
            background: #d4edda;
            color: #155724;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Attendance Recording</h1>
        
        <div class="links">
            <a href="add_attendance.php">Record Attendance Here</a>
            <a href="index.php">Back to Menu</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'cancelled'): ?>
            <div class="msg">Attendance record cancelled successfully!</div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Record #</th>
                    <th>Emp. ID</th>
                    <th>Date/Time In</th>
                    <th>Date/Time Out</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $timeIn = date('m/d/y g:iA', strtotime($row['attTimeIn']));
                        $timeOut = $row['attTimeOut'] ? date('m/d/y g:iA', strtotime($row['attTimeOut'])) : 'N/A';
                        $statusClass = ($row['attStat'] == 'Cancelled') ? 'cancelled' : '';
                        
                        echo "<tr>";
                        echo "<td>" . $row['attRN'] . "</td>";
                        echo "<td>" . $row['empID'] . "</td>";
                        echo "<td>" . $timeIn . "</td>";
                        echo "<td class='$statusClass'>" . $timeOut . "</td>";
                        echo "<td class='$statusClass'>" . $row['attStat'] . "</td>";
                        echo "<td>";
                        if ($row['attStat'] != 'Cancelled') {
                            echo "<a href='attendance.php?cancel=" . $row['attRN'] . "' class='btn-cancel' onclick='return confirm(\"Are you sure you want to cancel this attendance record?\")'>Cancel</a>";
                        } else {
                            echo "<span style='color: #999;'>Cancelled</span>";
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>No attendance records found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

