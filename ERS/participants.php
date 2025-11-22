<?php
require_once 'config.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $evCode = $_POST['evCode'];
            $partFName = $_POST['partFName'];
            $partLName = $_POST['partLName'];
            $partDRate = $_POST['partDRate'];
            
            $stmt = $conn->prepare("INSERT INTO participants (evCode, partFName, partLName, partDRate) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issd", $evCode, $partFName, $partLName, $partDRate);
            if ($stmt->execute()) {
                header("Location: participants.php?msg=added");
            } else {
                header("Location: participants.php?error=add_failed&reason=" . urlencode($stmt->error));
            }
            $stmt->close();
        }
        elseif ($_POST['action'] == 'update') {
            $partID = $_POST['partID'];
            $evCode = $_POST['evCode'];
            $partFName = $_POST['partFName'];
            $partLName = $_POST['partLName'];
            $partDRate = $_POST['partDRate'];
            
            $stmt = $conn->prepare("UPDATE participants SET evCode=?, partFName=?, partLName=?, partDRate=? WHERE partID=?");
            $stmt->bind_param("issdi", $evCode, $partFName, $partLName, $partDRate, $partID);
            if ($stmt->execute()) {
                header("Location: participants.php?msg=updated");
            } else {
                header("Location: participants.php?error=update_failed&reason=" . urlencode($stmt->error));
            }
            $stmt->close();
        }
        elseif ($_POST['action'] == 'delete') {
            $partID = intval($_POST['partID']);
            
            // Check if participant has registration records (foreign key constraint)
            $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM registration WHERE partID = ?");
            $check_stmt->bind_param("i", $partID);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            $check_row = $check_result->fetch_assoc();
            $check_stmt->close();
            
            if ($check_row['count'] > 0) {
                // Participant has registrations, cannot delete
                header("Location: participants.php?error=cannot_delete&reason=This participant has registration records. Please delete all registration records first.");
            } else {
                // No registrations, safe to delete
                $stmt = $conn->prepare("DELETE FROM participants WHERE partID=?");
                $stmt->bind_param("i", $partID);
                if ($stmt->execute()) {
                    header("Location: participants.php?msg=deleted");
                } else {
                    $error = $stmt->error;
                    if (strpos($error, 'foreign key') !== false || strpos($error, '1451') !== false) {
                        header("Location: participants.php?error=cannot_delete&reason=This participant has related records. Please delete all registration records first.");
                    } else {
                        header("Location: participants.php?error=delete_failed&reason=" . urlencode($error));
                    }
                }
                $stmt->close();
            }
        }
    }
}

// Get participant for editing
$editParticipant = null;
if (isset($_GET['edit'])) {
    $editID = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM participants WHERE partID = ?");
    $stmt->bind_param("i", $editID);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $editParticipant = $result->fetch_assoc();
    }
    $stmt->close();
}

// Get events for dropdown
$events_result = $conn->query("SELECT * FROM events ORDER BY evCode");
$events = [];
while ($row = $events_result->fetch_assoc()) {
    $events[] = $row;
}

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$participants = [];
if ($search) {
    $stmt = $conn->prepare("SELECT p.*, e.evName FROM participants p LEFT JOIN events e ON p.evCode = e.evCode WHERE p.partFName LIKE ? OR p.partLName LIKE ?");
    $searchTerm = "%$search%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $participants[] = $row;
    }
    $stmt->close();
} else {
    $result = $conn->query("SELECT p.*, e.evName FROM participants p LEFT JOIN events e ON p.evCode = e.evCode ORDER BY p.partID");
    while ($row = $result->fetch_assoc()) {
        $participants[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participants Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .nav { margin-bottom: 20px; }
        .nav a { color: #667eea; text-decoration: none; padding: 10px 15px; background: #f0f0f0; border-radius: 5px; display: inline-block; margin-right: 10px; }
        .nav a:hover { background: #667eea; color: white; }
        .form-section { background: #f9f9f9; padding: 20px; border-radius: 5px; margin-bottom: 30px; }
        .form-section h2 { color: #667eea; margin-bottom: 15px; }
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
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-primary { background: #667eea; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn:hover { opacity: 0.9; }
        .search-box { margin-bottom: 20px; }
        .search-box input { padding: 10px; width: 300px; border: 1px solid #ddd; border-radius: 5px; }
        .search-box button { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .actions { display: flex; gap: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Participants Management</h1>
        <div class="nav">
            <a href="index.php">← Back to Home</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'added'): ?>
                <div class="msg">Participant added successfully!</div>
            <?php elseif ($_GET['msg'] == 'updated'): ?>
                <div class="msg">Participant updated successfully!</div>
            <?php elseif ($_GET['msg'] == 'deleted'): ?>
                <div class="msg"> Participant deleted successfully!</div>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="error-msg">
                <?php if ($_GET['error'] == 'cannot_delete'): ?>
                    <strong>Cannot Delete Participant</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'This participant has related records that prevent deletion.'; ?>
                <?php elseif ($_GET['error'] == 'add_failed'): ?>
                    <strong> Failed to Add Participant</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'An error occurred while adding the participant.'; ?>
                <?php elseif ($_GET['error'] == 'update_failed'): ?>
                    <strong> Failed to Update Participant</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'An error occurred while updating the participant.'; ?>
                <?php elseif ($_GET['error'] == 'delete_failed'): ?>
                    <strong>Failed to Delete Participant</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'An error occurred while deleting the participant.'; ?>
                <?php else: ?>
                    <strong>Error</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'An error occurred.'; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Participant Form -->
        <div class="form-section">
            <h2><?php echo $editParticipant ? 'Edit Participant' : 'Add New Participant'; ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $editParticipant ? 'update' : 'add'; ?>">
                <?php if ($editParticipant): ?>
                    <input type="hidden" name="partID" value="<?php echo $editParticipant['partID']; ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Event:</label>
                    <select name="evCode" required>
                        <option value="">Select Event</option>
                        <?php foreach ($events as $event): ?>
                            <option value="<?php echo $event['evCode']; ?>"
                                <?php echo ($editParticipant && $editParticipant['evCode'] == $event['evCode']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($event['evName']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>First Name:</label>
                    <input type="text" name="partFName" value="<?php echo $editParticipant ? htmlspecialchars($editParticipant['partFName']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Last Name:</label>
                    <input type="text" name="partLName" value="<?php echo $editParticipant ? htmlspecialchars($editParticipant['partLName']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Discount Rate (%):</label>
                    <input type="number" name="partDRate" step="0.01" min="0" max="100" 
                           value="<?php echo $editParticipant ? $editParticipant['partDRate'] : '0'; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $editParticipant ? 'Update Participant' : 'Add Participant'; ?></button>
                <?php if ($editParticipant): ?>
                    <a href="participants.php" class="btn" style="background: #6c757d; color: white; text-decoration: none; display: inline-block; margin-left: 10px;">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Search Box -->
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Search by First Name or Last Name..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
                <a href="participants.php" style="margin-left: 10px; color: #667eea;">Clear</a>
            </form>
        </div>

        <!-- Participants Table -->
        <h2>Participants List</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Discount Rate</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($participants)): ?>
                    <tr><td colspan="6" style="text-align: center;">No participants found</td></tr>
                <?php else: ?>
                    <?php foreach ($participants as $participant): ?>
                        <tr>
                            <td><?php echo $participant['partID']; ?></td>
                            <td><?php echo htmlspecialchars($participant['evName'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($participant['partFName']); ?></td>
                            <td><?php echo htmlspecialchars($participant['partLName']); ?></td>
                            <td><?php echo number_format($participant['partDRate'], 2); ?>%</td>
                            <td class="actions">
                                <a href="participants.php?edit=<?php echo $participant['partID']; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="btn btn-success" style="text-decoration: none;">Update</a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this participant?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="partID" value="<?php echo $participant['partID']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>

