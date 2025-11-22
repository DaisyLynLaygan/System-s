<?php
/**
 * Candidates Management Module
 * Functions: Add, Update, Deactivate candidates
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

// Handle Add Candidate
if (isset($_POST['add_candidate'])) {
    $candName = trim($_POST['candName']);
    $candMName = trim($_POST['candMName']);
    $candLName = trim($_POST['candLName']);
    $posID = intval($_POST['posID']);
    
    if (!empty($candName) && !empty($candLName) && $posID > 0) {
        $candName = mysqli_real_escape_string($conn, $candName);
        $candMName = mysqli_real_escape_string($conn, $candMName);
        $candLName = mysqli_real_escape_string($conn, $candLName);
        
        $query = "INSERT INTO candidates (candName, candMName, candLName, posID, candStat) 
                  VALUES ('$candName', '$candMName', '$candLName', $posID, 'Active')";
        
        if (mysqli_query($conn, $query)) {
            $message = 'Candidate added successfully!';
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

// Handle Update Candidate
if (isset($_POST['update_candidate'])) {
    $candID = intval($_POST['candID']);
    $candName = trim($_POST['candName']);
    $candMName = trim($_POST['candMName']);
    $candLName = trim($_POST['candLName']);
    $posID = intval($_POST['posID']);
    
    if (!empty($candName) && !empty($candLName) && $posID > 0) {
        $candName = mysqli_real_escape_string($conn, $candName);
        $candMName = mysqli_real_escape_string($conn, $candMName);
        $candLName = mysqli_real_escape_string($conn, $candLName);
        
        $query = "UPDATE candidates SET candName = '$candName', candMName = '$candMName', 
                  candLName = '$candLName', posID = $posID WHERE candID = $candID";
        
        if (mysqli_query($conn, $query)) {
            $message = 'Candidate updated successfully!';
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

// Handle Deactivate/Activate Candidate
if (isset($_GET['toggle_status'])) {
    $candID = intval($_GET['toggle_status']);
    $query = "UPDATE candidates SET candStat = IF(candStat = 'Active', 'Inactive', 'Active') 
              WHERE candID = $candID";
    
    if (mysqli_query($conn, $query)) {
        $message = 'Candidate status updated successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error: ' . mysqli_error($conn);
        $message_type = 'error';
    }
}

// Get all active positions for dropdown
$pos_query = "SELECT * FROM positions WHERE posStat = 'Active' ORDER BY posName";
$pos_result = mysqli_query($conn, $pos_query);
$positions = array();
if ($pos_result) {
    while ($row = mysqli_fetch_assoc($pos_result)) {
        $positions[] = $row;
    }
}

// Get all candidates with position names
$query = "SELECT c.*, p.posName FROM candidates c 
          LEFT JOIN positions p ON c.posID = p.posID 
          ORDER BY c.posID, c.candLName";
$result = mysqli_query($conn, $query);
$candidates = array();
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $candidates[] = $row;
    }
}

// Get candidate for editing
$edit_candidate = null;
if (isset($_GET['edit'])) {
    $candID = intval($_GET['edit']);
    $query = "SELECT * FROM candidates WHERE candID = $candID";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $edit_candidate = mysqli_fetch_assoc($result);
    }
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidates Management - Election System</title>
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
        select {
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
        <h1>👤 Candidates Management</h1>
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
            <h2><?php echo $edit_candidate ? 'Update Candidate' : 'Add New Candidate'; ?></h2>
            <form method="POST" action="">
                <?php if ($edit_candidate): ?>
                    <input type="hidden" name="candID" value="<?php echo $edit_candidate['candID']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>First Name: *</label>
                    <input type="text" name="candName" 
                           value="<?php echo $edit_candidate ? htmlspecialchars($edit_candidate['candName']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label>Middle Name:</label>
                    <input type="text" name="candMName" 
                           value="<?php echo $edit_candidate ? htmlspecialchars($edit_candidate['candMName']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Last Name: *</label>
                    <input type="text" name="candLName" 
                           value="<?php echo $edit_candidate ? htmlspecialchars($edit_candidate['candLName']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label>Position: *</label>
                    <select name="posID" required>
                        <option value="">Select Position</option>
                        <?php foreach ($positions as $pos): ?>
                            <option value="<?php echo $pos['posID']; ?>"
                                <?php echo ($edit_candidate && $edit_candidate['posID'] == $pos['posID']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($pos['posName']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" name="<?php echo $edit_candidate ? 'update_candidate' : 'add_candidate'; ?>" 
                        class="btn btn-primary">
                    <?php echo $edit_candidate ? 'Update Candidate' : 'Add Candidate'; ?>
                </button>
                
                <?php if ($edit_candidate): ?>
                    <a href="candidates.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Candidates Table -->
        <div class="table-section">
            <h2>All Candidates</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($candidates)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No candidates found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($candidates as $cand): ?>
                            <tr>
                                <td><?php echo $cand['candID']; ?></td>
                                <td><?php echo htmlspecialchars($cand['candName'] . ' ' . $cand['candMName'] . ' ' . $cand['candLName']); ?></td>
                                <td><?php echo htmlspecialchars($cand['posName']); ?></td>
                                <td>
                                    <span class="status-<?php echo strtolower($cand['candStat']); ?>">
                                        <?php echo $cand['candStat']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?edit=<?php echo $cand['candID']; ?>" class="action-btn btn-edit">Edit</a>
                                    <a href="?toggle_status=<?php echo $cand['candID']; ?>" 
                                       class="action-btn btn-toggle">
                                        <?php echo $cand['candStat'] == 'Active' ? 'Deactivate' : 'Activate'; ?>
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

