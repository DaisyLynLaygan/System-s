<?php
// ============================================
// COACH LIST PAGE (READ)
// ============================================
// This page shows all coaches in a table

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['userName'])) {
    header("Location: login.php");
    exit();
}

// Get all coaches with department names
$query = "SELECT c.*, d.deptName 
          FROM coach c 
          LEFT JOIN department d ON c.deptID = d.deptID 
          ORDER BY c.lName, c.fName";
$stmt = $conn->prepare($query);
$stmt->execute();
$coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach List - UC Intramurals</title>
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
        <h1>👨‍🏫 Coach List</h1>
        
        <table>
            <thead>
                <tr>
                    <th>ID Number</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Mobile</th>
                    <th>Department</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($coaches) > 0): ?>
                    <?php foreach ($coaches as $coach): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($coach['userName']); ?></td>
                        <td><?php echo htmlspecialchars($coach['fName']); ?></td>
                        <td><?php echo htmlspecialchars($coach['lName']); ?></td>
                        <td><?php echo htmlspecialchars($coach['mobile']); ?></td>
                        <td><?php echo htmlspecialchars($coach['deptName'] ?? 'N/A'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999;">No coaches found.</td>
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
