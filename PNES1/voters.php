<?php
/**
 * Voters Management Module
 * Functions: Add, Update, Deactivate voters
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

// Handle Add Voter
if (isset($_POST['add_voter'])) {
    $voterID = trim($_POST['voterID']);
    $voterPass = trim($_POST['voterPass']);
    $voterFName = trim($_POST['voterFName']);
    $voterMName = trim($_POST['voterMName']);
    $voterLName = trim($_POST['voterLName']);
    
    if (!empty($voterID) && !empty($voterPass) && !empty($voterFName) && !empty($voterLName)) {
        $voterID = mysqli_real_escape_string($conn, $voterID);
        $voterPass = mysqli_real_escape_string($conn, $voterPass);
        $voterFName = mysqli_real_escape_string($conn, $voterFName);
        $voterMName = mysqli_real_escape_string($conn, $voterMName);
        $voterLName = mysqli_real_escape_string($conn, $voterLName);
        
        // Check if voterID already exists
        $check_query = "SELECT * FROM voters WHERE voterID = '$voterID'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $message = 'Voter ID already exists!';
            $message_type = 'error';
        } else {
            $query = "INSERT INTO voters (voterID, voterPass, voterFName, voterMName, voterLName, voterStat, voted) 
                      VALUES ('$voterID', '$voterPass', '$voterFName', '$voterMName', '$voterLName', 'Active', 'No')";
            
            if (mysqli_query($conn, $query)) {
                $message = 'Voter added successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        }
    } else {
        $message = 'Please fill in all required fields!';
        $message_type = 'error';
    }
}

// Handle Update Voter
if (isset($_POST['update_voter'])) {
    $voterID = trim($_POST['voterID']);
    $voterPass = trim($_POST['voterPass']);
    $voterFName = trim($_POST['voterFName']);
    $voterMName = trim($_POST['voterMName']);
    $voterLName = trim($_POST['voterLName']);
    
    if (!empty($voterID) && !empty($voterPass) && !empty($voterFName) && !empty($voterLName)) {
        $voterID = mysqli_real_escape_string($conn, $voterID);
        $voterPass = mysqli_real_escape_string($conn, $voterPass);
        $voterFName = mysqli_real_escape_string($conn, $voterFName);
        $voterMName = mysqli_real_escape_string($conn, $voterMName);
        $voterLName = mysqli_real_escape_string($conn, $voterLName);
        
        $query = "UPDATE voters SET voterPass = '$voterPass', voterFName = '$voterFName', 
                  voterMName = '$voterMName', voterLName = '$voterLName' WHERE voterID = '$voterID'";
        
        if (mysqli_query($conn, $query)) {
            $message = 'Voter updated successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    } else {
        $message = 'Please fill in all required fields!';
        $message_type = 'error';
    }
}

// Handle Deactivate/Activate Voter
if (isset($_GET['toggle_status'])) {
    $voterID = mysqli_real_escape_string($conn, $_GET['toggle_status']);
    $query = "UPDATE voters SET voterStat = IF(voterStat = 'Active', 'Inactive', 'Active') 
              WHERE voterID = '$voterID'";
    
    if (mysqli_query($conn, $query)) {
        $message = 'Voter status updated successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error: ' . mysqli_error($conn);
        $message_type = 'error';
    }
}

// Get all voters
$query = "SELECT * FROM voters ORDER BY voterLName, voterFName";
$result = mysqli_query($conn, $query);
$voters = array();
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $voters[] = $row;
    }
}

// Get voter for editing
$edit_voter = null;
if (isset($_GET['edit'])) {
    $voterID = mysqli_real_escape_string($conn, $_GET['edit']);
    $query = "SELECT * FROM voters WHERE voterID = '$voterID'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $edit_voter = mysqli_fetch_assoc($result);
    }
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voters Management - Election System</title>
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
        input[type="password"] {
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
        .voted-yes {
            color: blue;
            font-weight: bold;
        }
        .voted-no {
            color: gray;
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
        <h1>🗳️ Voters Management</h1>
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
            <h2><?php echo $edit_voter ? 'Update Voter' : 'Add New Voter'; ?></h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Voter ID: *</label>
                    <input type="text" name="voterID" 
                           value="<?php echo $edit_voter ? htmlspecialchars($edit_voter['voterID']) : ''; ?>" 
                           <?php echo $edit_voter ? 'readonly' : ''; ?> required>
                </div>
                
                <div class="form-group">
                    <label>Password: *</label>
                    <input type="password" name="voterPass" 
                           value="<?php echo $edit_voter ? htmlspecialchars($edit_voter['voterPass']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label>First Name: *</label>
                    <input type="text" name="voterFName" 
                           value="<?php echo $edit_voter ? htmlspecialchars($edit_voter['voterFName']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label>Middle Name:</label>
                    <input type="text" name="voterMName" 
                           value="<?php echo $edit_voter ? htmlspecialchars($edit_voter['voterMName']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Last Name: *</label>
                    <input type="text" name="voterLName" 
                           value="<?php echo $edit_voter ? htmlspecialchars($edit_voter['voterLName']) : ''; ?>" 
                           required>
                </div>
                
                <button type="submit" name="<?php echo $edit_voter ? 'update_voter' : 'add_voter'; ?>" 
                        class="btn btn-primary">
                    <?php echo $edit_voter ? 'Update Voter' : 'Add Voter'; ?>
                </button>
                
                <?php if ($edit_voter): ?>
                    <a href="voters.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Voters Table -->
        <div class="table-section">
            <h2>All Voters</h2>
            <table>
                <thead>
                    <tr>
                        <th>Voter ID</th>
                        <th>Full Name</th>
                        <th>Status</th>
                        <th>Voted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($voters)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No voters found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($voters as $voter): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($voter['voterID']); ?></td>
                                <td><?php echo htmlspecialchars($voter['voterFName'] . ' ' . $voter['voterMName'] . ' ' . $voter['voterLName']); ?></td>
                                <td>
                                    <span class="status-<?php echo strtolower($voter['voterStat']); ?>">
                                        <?php echo $voter['voterStat']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="voted-<?php echo strtolower($voter['voted']); ?>">
                                        <?php echo $voter['voted']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?edit=<?php echo urlencode($voter['voterID']); ?>" class="action-btn btn-edit">Edit</a>
                                    <a href="?toggle_status=<?php echo urlencode($voter['voterID']); ?>" 
                                       class="action-btn btn-toggle">
                                        <?php echo $voter['voterStat'] == 'Active' ? 'Deactivate' : 'Activate'; ?>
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

