<?php
// ============================================
// DEPARTMENT LIST PAGE (READ)
// ============================================
// This page shows all departments in a table
// Admin can create, edit, and delete departments
// Other users can only view

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['userName'])) {
    header("Location: login.php");
    exit();
}

$userRole = $_SESSION['role'];
$isAdmin = ($userRole == 'admin');

// Get all departments from database
$query = "SELECT * FROM department ORDER BY deptID";
$stmt = $conn->prepare($query);
$stmt->execute();
$departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Management - UC Intramurals</title>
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
        <h1>📁 Department Management</h1>
        
        <?php if ($isAdmin): ?>
        <div class="actions">
            <a href="department_add.php" class="btn btn-primary">➕ Add New Department</a>
        </div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>Department ID</th>
                    <th>Department Name</th>
                    <?php if ($isAdmin): ?>
                    <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (count($departments) > 0): ?>
                    <?php foreach ($departments as $dept): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($dept['deptID']); ?></td>
                        <td><?php echo htmlspecialchars($dept['deptName']); ?></td>
                        <?php if ($isAdmin): ?>
                        <td>
                            <a href="department_edit.php?id=<?php echo $dept['deptID']; ?>" class="btn btn-edit">✏️ Edit</a>
                            <a href="department_delete.php?id=<?php echo $dept['deptID']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this department?');">🗑️ Delete</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: #999;">No departments found.</td>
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

