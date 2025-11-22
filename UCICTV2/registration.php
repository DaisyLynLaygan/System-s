<?php
/**
 * Registration Management (Admin Only)
 * Allows admins to manage student registrations
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            // Add new registration
            $idNum = $_POST['idNum'];
            $campus = $_POST['campus'];
            $studFName = $_POST['studFName'];
            $studLName = $_POST['studLName'];
            
            try {
                $stmt = $conn->prepare("INSERT INTO registration (idNum, campus, studFName, studLName, attended, approvalStatus) VALUES (?, ?, ?, ?, 'No', 'Pending')");
                $stmt->execute([$idNum, $campus, $studFName, $studLName]);
                $message = "Student registered successfully!";
                $messageType = "success";
            } catch(PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $messageType = "error";
            }
        } elseif ($_POST['action'] == 'edit') {
            // Update registration
            $idNum = $_POST['idNum'];
            $campus = $_POST['campus'];
            $studFName = $_POST['studFName'];
            $studLName = $_POST['studLName'];
            $amountPaid = !empty($_POST['amountPaid']) ? $_POST['amountPaid'] : null;
            
            try {
                $stmt = $conn->prepare("UPDATE registration SET campus = ?, studFName = ?, studLName = ?, amountPaid = ? WHERE idNum = ?");
                $stmt->execute([$campus, $studFName, $studLName, $amountPaid, $idNum]);
                $message = "Student updated successfully!";
                $messageType = "success";
            } catch(PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $messageType = "error";
            }
        } elseif ($_POST['action'] == 'approve') {
            // Approve student
            $idNum = $_POST['idNum'];
            try {
                $stmt = $conn->prepare("UPDATE registration SET approvalStatus = 'Approved' WHERE idNum = ?");
                $stmt->execute([$idNum]);
                $message = "Student approved successfully!";
                $messageType = "success";
            } catch(PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $messageType = "error";
            }
        } elseif ($_POST['action'] == 'reject') {
            // Reject student
            $idNum = $_POST['idNum'];
            try {
                $stmt = $conn->prepare("UPDATE registration SET approvalStatus = 'Rejected' WHERE idNum = ?");
                $stmt->execute([$idNum]);
                $message = "Student rejected.";
                $messageType = "success";
            } catch(PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $messageType = "error";
            }
        } elseif ($_POST['action'] == 'delete') {
            // Delete registration
            $idNum = $_POST['idNum'];
            
            try {
                $stmt = $conn->prepare("DELETE FROM registration WHERE idNum = ?");
                $stmt->execute([$idNum]);
                $message = "Student deleted successfully!";
                $messageType = "success";
            } catch(PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $messageType = "error";
            }
        }
    }
}

// Get student data for editing
$editStudent = null;
if (isset($_GET['edit'])) {
    $idNum = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM registration WHERE idNum = ?");
    $stmt->execute([$idNum]);
    $editStudent = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$registrations = [];

if (!empty($search)) {
    // Search by ID, First Name, Last Name, or Campus
    $searchTerm = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM registration WHERE idNum LIKE ? OR studFName LIKE ? OR studLName LIKE ? OR campus LIKE ? ORDER BY studLName, studFName");
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Fetch all registrations
    $stmt = $conn->query("SELECT * FROM registration ORDER BY studLName, studFName");
    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - UC ICT Congress</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Register a Student here | <a href="admin_dashboard.php" class="back-button">Back to Menu</a></h1>
        
        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Registration Form -->
        <h2><?php echo $editStudent ? 'Edit Student' : 'Add New Student'; ?></h2>
        <form method="POST" action="registration.php">
            <input type="hidden" name="action" value="<?php echo $editStudent ? 'edit' : 'add'; ?>">
            <?php if ($editStudent): ?>
                <input type="hidden" name="idNum" value="<?php echo htmlspecialchars($editStudent['idNum']); ?>">
                <div class="form-group">
                    <label>ID Number:</label>
                    <input type="text" value="<?php echo htmlspecialchars($editStudent['idNum']); ?>" disabled>
                </div>
            <?php else: ?>
                <div class="form-group">
                    <label>ID Number:</label>
                    <input type="text" name="idNum" required>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label>Campus:</label>
                <select name="campus" required>
                    <option value="">Select Campus</option>
                    <option value="Main" <?php echo ($editStudent && $editStudent['campus'] == 'Main') ? 'selected' : ''; ?>>Main</option>
                    <option value="Banilad" <?php echo ($editStudent && $editStudent['campus'] == 'Banilad') ? 'selected' : ''; ?>>Banilad</option>
                    <option value="LM" <?php echo ($editStudent && $editStudent['campus'] == 'LM') ? 'selected' : ''; ?>>LM</option>
                    <option value="Pardo" <?php echo ($editStudent && $editStudent['campus'] == 'Pardo') ? 'selected' : ''; ?>>Pardo</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="studFName" value="<?php echo $editStudent ? htmlspecialchars($editStudent['studFName']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="studLName" value="<?php echo $editStudent ? htmlspecialchars($editStudent['studLName']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Amount Paid (Optional):</label>
                <input type="number" name="amountPaid" step="0.01" min="0" value="<?php echo $editStudent ? ($editStudent['amountPaid'] ? htmlspecialchars($editStudent['amountPaid']) : '') : ''; ?>" placeholder="Enter amount if paid">
                <small style="color: #666;">Leave empty if not paid yet</small>
            </div>
            
            <button type="submit" class="btn btn-primary"><?php echo $editStudent ? 'Update Student' : 'Register Student'; ?></button>
            <?php if ($editStudent): ?>
                <a href="registration.php" class="btn btn-info">Cancel</a>
            <?php endif; ?>
        </form>
        
        <!-- Search Box -->
        <div style="margin: 20px 0;">
            <h2>Search Students</h2>
            <form method="GET" action="registration.php" style="display: flex; gap: 10px; align-items: center;">
                <input type="text" name="search" placeholder="Search by ID, Name, or Campus..." 
                       value="<?php echo htmlspecialchars($search); ?>" 
                       style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="registration.php" class="btn btn-info" style="text-decoration: none;">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Registration List -->
        <h2>Registered Students <?php echo !empty($search) ? '(Search Results)' : ''; ?></h2>
        <table>
            <thead>
                <tr>
                    <th>ID#</th>
                    <th>Name</th>
                    <th>Campus</th>
                    <th>Amount Paid</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($registrations)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No registrations found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($registrations as $reg): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reg['idNum']); ?></td>
                            <td><?php echo htmlspecialchars($reg['studLName'] . ', ' . $reg['studFName']); ?></td>
                            <td><?php echo htmlspecialchars($reg['campus']); ?></td>
                            <td><?php echo $reg['amountPaid'] ? '₱' . number_format($reg['amountPaid'], 2) : 'Not paid'; ?></td>
                            <td>
                                <span style="color: <?php 
                                    echo ($reg['approvalStatus'] ?? 'Pending') == 'Approved' ? 'green' : 
                                        (($reg['approvalStatus'] ?? 'Pending') == 'Rejected' ? 'red' : 'orange'); 
                                ?>; font-weight: bold;">
                                    <?php echo htmlspecialchars($reg['approvalStatus'] ?? 'Pending'); ?>
                                </span>
                            </td>
                            <td style="display: flex; gap: 5px; flex-wrap: wrap;">
                                <a href="registration.php?edit=<?php echo $reg['idNum']; ?>" class="btn btn-info" style="text-decoration: none; padding: 5px 10px; font-size: 14px;">Edit</a>
                                <?php if (($reg['approvalStatus'] ?? 'Pending') != 'Approved'): ?>
                                    <form method="POST" action="registration.php" style="display: inline;">
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="idNum" value="<?php echo $reg['idNum']; ?>">
                                        <button type="submit" class="btn btn-success" style="padding: 5px 10px; font-size: 14px;">Approve</button>
                                    </form>
                                <?php endif; ?>
                                <?php if (($reg['approvalStatus'] ?? 'Pending') != 'Rejected'): ?>
                                    <form method="POST" action="registration.php" style="display: inline;">
                                        <input type="hidden" name="action" value="reject">
                                        <input type="hidden" name="idNum" value="<?php echo $reg['idNum']; ?>">
                                        <button type="submit" class="btn btn-warning" style="padding: 5px 10px; font-size: 14px;" onclick="return confirm('Reject this student?');">Reject</button>
                                    </form>
                                <?php endif; ?>
                                <form method="POST" action="registration.php" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="idNum" value="<?php echo $reg['idNum']; ?>">
                                    <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 14px;" onclick="return confirm('Are you sure you want to delete this student?');">Del</button>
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

