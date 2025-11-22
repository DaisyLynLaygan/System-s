<?php
/**
 * Admin Registration Management (CRUD)
 * Only accessible by admins
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            // Add new registration
            $idNum = $_POST['idNum'];
            $campus = $_POST['campus'];
            $studFName = $_POST['studFName'];
            $studLName = $_POST['studLName'];
            $amountPaid = $_POST['amountPaid'];
            
            try {
                $stmt = $conn->prepare("INSERT INTO registration (idNum, campus, studFName, studLName, amountPaid, attended) VALUES (?, ?, ?, ?, ?, 'No')");
                $stmt->execute([$idNum, $campus, $studFName, $studLName, $amountPaid]);
                $message = "Student registered successfully!";
                $messageType = "success";
            } catch(PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $messageType = "error";
            }
        } elseif ($_POST['action'] == 'update') {
            // Update registration
            $idNum = $_POST['idNum'];
            $campus = $_POST['campus'];
            $studFName = $_POST['studFName'];
            $studLName = $_POST['studLName'];
            $amountPaid = $_POST['amountPaid'];
            
            try {
                $stmt = $conn->prepare("UPDATE registration SET campus = ?, studFName = ?, studLName = ?, amountPaid = ? WHERE idNum = ?");
                $stmt->execute([$campus, $studFName, $studLName, $amountPaid, $idNum]);
                $message = "Student updated successfully!";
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
    <title>Registration (Admin) - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Register a Student here | <a href="admin_dashboard.php" class="back-button">Back to Menu</a></h1>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Registration Form -->
        <h2><?php echo $editStudent ? 'Edit Student' : 'Add New Student'; ?></h2>
        <form method="POST" action="registration.php">
            <input type="hidden" name="action" value="<?php echo $editStudent ? 'update' : 'add'; ?>">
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
                <label>Amount Paid:</label>
                <input type="number" name="amountPaid" step="0.01" value="<?php echo $editStudent ? htmlspecialchars($editStudent['amountPaid']) : ''; ?>" required>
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
                    <th>Amount</th>
                    <th>Attended</th>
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
                            <td><?php echo number_format($reg['amountPaid'], 2); ?></td>
                            <td><?php echo htmlspecialchars($reg['attended']); ?></td>
                            <td>
                                <a href="registration.php?edit=<?php echo $reg['idNum']; ?>" class="btn btn-info">Edit</a>
                                <form method="POST" action="registration.php" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="idNum" value="<?php echo $reg['idNum']; ?>">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?');">Del</button>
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
