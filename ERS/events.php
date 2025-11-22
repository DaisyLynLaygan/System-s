<?php
require_once 'config.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $evName = $_POST['evName'];
            $evDate = $_POST['evDate'];
            $evVenue = $_POST['evVenue'];
            $evRFee = $_POST['evRFee'];
            
            $stmt = $conn->prepare("INSERT INTO events (evName, evDate, evVenue, evRFee) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssd", $evName, $evDate, $evVenue, $evRFee);
            if ($stmt->execute()) {
                header("Location: events.php?msg=added");
            } else {
                header("Location: events.php?error=add_failed&reason=" . urlencode($stmt->error));
            }
            $stmt->close();
        }
        elseif ($_POST['action'] == 'update') {
            $evCode = $_POST['evCode'];
            $evName = $_POST['evName'];
            $evDate = $_POST['evDate'];
            $evVenue = $_POST['evVenue'];
            $evRFee = $_POST['evRFee'];
            
            $stmt = $conn->prepare("UPDATE events SET evName=?, evDate=?, evVenue=?, evRFee=? WHERE evCode=?");
            $stmt->bind_param("sssdi", $evName, $evDate, $evVenue, $evRFee, $evCode);
            if ($stmt->execute()) {
                header("Location: events.php?msg=updated");
            } else {
                header("Location: events.php?error=update_failed&reason=" . urlencode($stmt->error));
            }
            $stmt->close();
        }
        elseif ($_POST['action'] == 'delete') {
            $evCode = intval($_POST['evCode']);
            
            // Check if event has participants (foreign key constraint)
            $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM participants WHERE evCode = ?");
            $check_stmt->bind_param("i", $evCode);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            $check_row = $check_result->fetch_assoc();
            $check_stmt->close();
            
            if ($check_row['count'] > 0) {
                // Event has participants, cannot delete
                header("Location: events.php?error=cannot_delete&reason=This event has registered participants. Please delete all participants first.");
            } else {
                // No participants, safe to delete
                $stmt = $conn->prepare("DELETE FROM events WHERE evCode=?");
                $stmt->bind_param("i", $evCode);
                if ($stmt->execute()) {
                    header("Location: events.php?msg=deleted");
                } else {
                    $error = $stmt->error;
                    if (strpos($error, 'foreign key') !== false || strpos($error, '1451') !== false) {
                        header("Location: events.php?error=cannot_delete&reason=This event has related records. Please delete all participants first.");
                    } else {
                        header("Location: events.php?error=delete_failed&reason=" . urlencode($error));
                    }
                }
                $stmt->close();
            }
        }
    }
}

// Get event for editing
$editEvent = null;
if (isset($_GET['edit'])) {
    $editCode = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM events WHERE evCode = ?");
    $stmt->bind_param("i", $editCode);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $editEvent = $result->fetch_assoc();
    }
    $stmt->close();
}

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$events = [];
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM events WHERE evName LIKE ? OR evVenue LIKE ?");
    $searchTerm = "%$search%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
    $stmt->close();
} else {
    $result = $conn->query("SELECT * FROM events ORDER BY evCode");
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Management</title>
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
        <h1>Events Management</h1>
        <div class="nav">
            <a href="index.php">← Back to Home</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'added'): ?>
                <div class="msg">✅ Event added successfully!</div>
            <?php elseif ($_GET['msg'] == 'updated'): ?>
                <div class="msg">✅ Event updated successfully!</div>
            <?php elseif ($_GET['msg'] == 'deleted'): ?>
                <div class="msg">✅ Event deleted successfully!</div>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="error-msg">
                <?php if ($_GET['error'] == 'cannot_delete'): ?>
                    <strong>⚠️ Cannot Delete Event</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'This event has related records that prevent deletion.'; ?>
                <?php elseif ($_GET['error'] == 'add_failed'): ?>
                    <strong>⚠️ Failed to Add Event</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'An error occurred while adding the event.'; ?>
                <?php elseif ($_GET['error'] == 'update_failed'): ?>
                    <strong>⚠️ Failed to Update Event</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'An error occurred while updating the event.'; ?>
                <?php elseif ($_GET['error'] == 'delete_failed'): ?>
                    <strong>⚠️ Failed to Delete Event</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'An error occurred while deleting the event.'; ?>
                <?php else: ?>
                    <strong>⚠️ Error</strong><br>
                    <?php echo isset($_GET['reason']) ? htmlspecialchars($_GET['reason']) : 'An error occurred.'; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Event Form -->
        <div class="form-section">
            <h2><?php echo $editEvent ? 'Edit Event' : 'Add New Event'; ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $editEvent ? 'update' : 'add'; ?>">
                <?php if ($editEvent): ?>
                    <input type="hidden" name="evCode" value="<?php echo $editEvent['evCode']; ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Event Name:</label>
                    <input type="text" name="evName" value="<?php echo $editEvent ? htmlspecialchars($editEvent['evName']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Event Date:</label>
                    <input type="date" name="evDate" value="<?php echo $editEvent ? $editEvent['evDate'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Venue:</label>
                    <input type="text" name="evVenue" value="<?php echo $editEvent ? htmlspecialchars($editEvent['evVenue']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Registration Fee:</label>
                    <input type="number" name="evRFee" step="0.01" value="<?php echo $editEvent ? $editEvent['evRFee'] : ''; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $editEvent ? 'Update Event' : 'Add Event'; ?></button>
                <?php if ($editEvent): ?>
                    <a href="events.php" class="btn" style="background: #6c757d; color: white; text-decoration: none; display: inline-block; margin-left: 10px;">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Search Box -->
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Search by Event Name or Venue..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
                <a href="events.php" style="margin-left: 10px; color: #667eea;">Clear</a>
            </form>
        </div>

        <!-- Events Table -->
        <h2>Events List</h2>
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Registration Fee</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                    <tr><td colspan="6" style="text-align: center;">No events found</td></tr>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><?php echo $event['evCode']; ?></td>
                            <td><?php echo htmlspecialchars($event['evName']); ?></td>
                            <td><?php echo $event['evDate']; ?></td>
                            <td><?php echo htmlspecialchars($event['evVenue']); ?></td>
                            <td>₱<?php echo number_format($event['evRFee'], 2); ?></td>
                            <td class="actions">
                                <a href="events.php?edit=<?php echo $event['evCode']; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="btn btn-success" style="text-decoration: none;">Update</a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="evCode" value="<?php echo $event['evCode']; ?>">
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

