<?php
// Employees Management Page
// This page displays all employees and allows CRUD operations

require_once 'config.php';

// Handle Delete with Foreign Key Check
if (isset($_GET['delete'])) {
    $empID = intval($_GET['delete']);
    
    // Check if employee has attendance records (foreign key constraint)
    $check_sql = "SELECT COUNT(*) as count FROM Attendance WHERE empID = $empID";
    $check_result = mysqli_query($conn, $check_sql);
    $check_row = mysqli_fetch_assoc($check_result);
    
    if ($check_row['count'] > 0) {
        // Employee has attendance records, cannot delete
        header("Location: employees.php?error=cannot_delete&reason=This employee has attendance records. Please delete or cancel all attendance records first.");
    } else {
        // No attendance records, safe to delete
        $sql = "DELETE FROM Employees WHERE empID = $empID";
        if (mysqli_query($conn, $sql)) {
            header("Location: employees.php?msg=deleted");
        } else {
            // Check if it's a foreign key error
            $error = mysqli_error($conn);
            if (strpos($error, 'foreign key') !== false || strpos($error, '1451') !== false) {
                header("Location: employees.php?error=cannot_delete&reason=This employee has related records. Please delete all related attendance records first.");
            } else {
                header("Location: employees.php?error=delete_failed&reason=" . urlencode($error));
            }
        }
    }
}

// Fetch all employees with department names
$sql = "SELECT e.*, d.depName 
        FROM Employees e 
        LEFT JOIN Departments d ON e.depCode = d.depCode 
        ORDER BY e.empID";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees Management</title>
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
        .btn-edit, .btn-del {
            padding: 5px 15px;
            text-decoration: none;
            border-radius: 3px;
            margin-right: 5px;
        }
        .btn-edit {
            background: #28a745;
            color: white;
        }
        .btn-del {
            background: #dc3545;
            color: white;
        }
        .btn-edit:hover, .btn-del:hover {
            opacity: 0.8;
        }
        .msg {
            padding: 10px;
            background: #d4edda;
            color: #155724;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error-msg {
            padding: 10px;
            background: #f8d7da;
            color: #721c24;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Employees Management</h1>
        
        <div class="links">
            <a href="add_employee.php">Add an Employee Here</a>
            <a href="index.php">Back to Menu</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="msg">Employee deleted successfully!</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="error-msg">
                <strong>Cannot Delete Employee</strong><br>
                <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'This employee has related records that prevent deletion.'; ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Dept.</th>
                    <th>Lastname</th>
                    <th>Firstname</th>
                    <th>Rate/Hour</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['empID'] . "</td>";
                        echo "<td>" . $row['depName'] . "</td>";
                        echo "<td>" . $row['empLName'] . "</td>";
                        echo "<td>" . $row['empFName'] . "</td>";
                        echo "<td>" . number_format($row['empRPH'], 2) . "</td>";
                        echo "<td>";
                        echo "<a href='edit_employee.php?id=" . $row['empID'] . "' class='btn-edit'>Edit</a>";
                        echo "<a href='employees.php?delete=" . $row['empID'] . "' class='btn-del' onclick='return confirm(\"Are you sure you want to delete this employee?\")'>Del</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>No employees found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

