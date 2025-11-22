<?php
// Departments Management Page
// This page displays all departments and allows CRUD operations

require_once 'config.php';

// Handle Delete with Foreign Key Check
if (isset($_GET['delete'])) {
    $depCode = intval($_GET['delete']);
    
    // Check if department has employees (foreign key constraint)
    $check_sql = "SELECT COUNT(*) as count FROM Employees WHERE depCode = $depCode";
    $check_result = mysqli_query($conn, $check_sql);
    $check_row = mysqli_fetch_assoc($check_result);
    
    if ($check_row['count'] > 0) {
        // Department has employees, cannot delete
        header("Location: departments.php?error=cannot_delete&reason=This department has employees assigned. Please reassign or delete all employees first.");
    } else {
        // No employees, safe to delete
        $sql = "DELETE FROM Departments WHERE depCode = $depCode";
        if (mysqli_query($conn, $sql)) {
            header("Location: departments.php?msg=deleted");
        } else {
            // Check if it's a foreign key error
            $error = mysqli_error($conn);
            if (strpos($error, 'foreign key') !== false || strpos($error, '1451') !== false) {
                header("Location: departments.php?error=cannot_delete&reason=This department has related records. Please delete all employees in this department first.");
            } else {
                header("Location: departments.php?error=delete_failed&reason=" . urlencode($error));
            }
        }
    }
}

// Fetch all departments
$sql = "SELECT * FROM Departments ORDER BY depCode";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments Management</title>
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
        <h1>Departments Management</h1>
        
        <div class="links">
            <a href="add_department.php">Add a Department Here</a>
            <a href="index.php">Back to Menu</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="msg">Department deleted successfully!</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="error-msg">
                <strong> Cannot Delete Department</strong><br>
                <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'This department has related records that prevent deletion.'; ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Head</th>
                    <th>Tel. No.</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['depCode'] . "</td>";
                        echo "<td>" . $row['depName'] . "</td>";
                        echo "<td>" . $row['depHead'] . "</td>";
                        echo "<td>" . $row['depTelNo'] . "</td>";
                        echo "<td>";
                        echo "<a href='edit_department.php?code=" . $row['depCode'] . "' class='btn-edit'>Edit</a>";
                        echo "<a href='departments.php?delete=" . $row['depCode'] . "' class='btn-del' onclick='return confirm(\"Are you sure you want to delete this department?\")'>Del</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No departments found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

