<?php
/**
 * Positions Management Module
 * Functions: Add, Update, Deactivate positions
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header('Location: index.php');
    exit();
}

$conn = getDBConnection();
$message = '';
$message_type = '';

// Handle Add Position
if (isset($_POST['add_position'])) {
    $posName = trim($_POST['posName']);
    $numOfPositions = intval($_POST['numOfPositions']);
    
    if (!empty($posName) && $numOfPositions > 0) {
        $posName = mysqli_real_escape_string($conn, $posName);
        $query = "INSERT INTO positions (posName, numOfPositions, posStat) 
                  VALUES ('$posName', $numOfPositions, 'Active')";
        
        if (mysqli_query($conn, $query)) {
            $message = 'Position added successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    } else {
        $message = 'Please fill in all fields correctly!';
        $message_type = 'error';
    }
}

// Handle Update Position
if (isset($_POST['update_position'])) {
    $posID = intval($_POST['posID']);
    $posName = trim($_POST['posName']);
    $numOfPositions = intval($_POST['numOfPositions']);
    
    if (!empty($posName) && $numOfPositions > 0) {
        $posName = mysqli_real_escape_string($conn, $posName);
        $query = "UPDATE positions SET posName = '$posName', numOfPositions = $numOfPositions 
                  WHERE posID = $posID";
        
        if (mysqli_query($conn, $query)) {
            $message = 'Position updated successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    } else {
        $message = 'Please fill in all fields correctly!';
        $message_type = 'error';
    }
}

// Handle Deactivate/Activate Position
if (isset($_GET['toggle_status'])) {
    $posID = intval($_GET['toggle_status']);
    $query = "UPDATE positions SET posStat = IF(posStat = 'Active', 'Inactive', 'Active') 
              WHERE posID = $posID";
    
    if (mysqli_query($conn, $query)) {
        $message = 'Position status updated successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error: ' . mysqli_error($conn);
        $message_type = 'error';
    }
}

// Get all positions
$query = "SELECT * FROM positions ORDER BY posID";
$result = mysqli_query($conn, $query);
$positions = array();
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $positions[] = $row;
    }
}

// Get position for editing
$edit_position = null;
if (isset($_GET['edit'])) {
    $posID = intval($_GET['edit']);
    $query = "SELECT * FROM positions WHERE posID = $posID";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $edit_position = mysqli_fetch_assoc($result);
    }
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Positions Management - Election System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .header {
            background: #667eea;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-section, .table-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        h2 {
            color: #667eea;
            margin-bottom: 20px;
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
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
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
        .status-active {
            color: green;
            font-weight: bold;
        }
        .status-inactive {
            color: red;
            font-weight: bold;
        }
        .action-btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 14px;
            margin-right: 5px;
        }
        .btn-edit {
            background: #28a745;
            color: white;
        }
        .btn-toggle {
            background: #ffc107;
            color: #000;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 Positions Management</h1>
        <a href="admin_dashboard.php">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <!-- Add/Edit Form -->
        <div class="form-section">
            <h2><?php echo $edit_position ? 'Update Position' : 'Add New Position'; ?></h2>
            <form method="POST" action="">
                <?php if ($edit_position): ?>
                    <input type="hidden" name="posID" value="<?php echo $edit_position['posID']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Position Name:</label>
                    <input type="text" name="posName" 
                           value="<?php echo $edit_position ? htmlspecialchars($edit_position['posName']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label>Number of Positions:</label>
                    <input type="number" name="numOfPositions" min="1" 
                           value="<?php echo $edit_position ? $edit_position['numOfPositions'] : '1'; ?>" 
                           required>
                </div>
                
                <button type="submit" name="<?php echo $edit_position ? 'update_position' : 'add_position'; ?>" 
                        class="btn btn-primary">
                    <?php echo $edit_position ? 'Update Position' : 'Add Position'; ?>
                </button>
                
                <?php if ($edit_position): ?>
                    <a href="positions.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Positions Table -->
        <div class="table-section">
            <h2>All Positions</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Position Name</th>
                        <th>Number of Positions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($positions)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No positions found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($positions as $pos): ?>
                            <tr>
                                <td><?php echo $pos['posID']; ?></td>
                                <td><?php echo htmlspecialchars($pos['posName']); ?></td>
                                <td><?php echo $pos['numOfPositions']; ?></td>
                                <td>
                                    <span class="status-<?php echo strtolower($pos['posStat']); ?>">
                                        <?php echo $pos['posStat']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?edit=<?php echo $pos['posID']; ?>" class="action-btn btn-edit">Edit</a>
                                    <a href="?toggle_status=<?php echo $pos['posID']; ?>" 
                                       class="action-btn btn-toggle">
                                        <?php echo $pos['posStat'] == 'Active' ? 'Deactivate' : 'Activate'; ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

