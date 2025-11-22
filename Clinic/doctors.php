<?php
/**
 * Doctors Management Module
 * Add, Search/Update, Search/Delete, View Doctors
 */
require_once 'config.php';

$message = '';
$messageType = '';
$editDoctor = null;

// Handle Add Doctor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $docID = intval($_POST['docID']);
    $docFName = mysqli_real_escape_string($conn, $_POST['docFName']);
    $docLName = mysqli_real_escape_string($conn, $_POST['docLName']);
    $docAddress = mysqli_real_escape_string($conn, $_POST['docAddress']);
    $docSpecial = mysqli_real_escape_string($conn, $_POST['docSpecial']);
    
    // Check if docID already exists
    $check = mysqli_query($conn, "SELECT * FROM Doctor WHERE docID = $docID");
    if (mysqli_num_rows($check) > 0) {
        $message = "Doctor ID already exists!";
        $messageType = "error";
    } else {
        $sql = "INSERT INTO Doctor (docID, docFName, docLName, docAddress, docSpecial) 
                VALUES ($docID, '$docFName', '$docLName', '$docAddress', '$docSpecial')";
        if (mysqli_query($conn, $sql)) {
            $message = "Doctor added successfully!";
            $messageType = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $messageType = "error";
        }
    }
}

// Handle Update Doctor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
    $docID = intval($_POST['docID']);
    $docFName = mysqli_real_escape_string($conn, $_POST['docFName']);
    $docLName = mysqli_real_escape_string($conn, $_POST['docLName']);
    $docAddress = mysqli_real_escape_string($conn, $_POST['docAddress']);
    $docSpecial = mysqli_real_escape_string($conn, $_POST['docSpecial']);
    
    $sql = "UPDATE Doctor SET docFName='$docFName', docLName='$docLName', 
            docAddress='$docAddress', docSpecial='$docSpecial' WHERE docID=$docID";
    if (mysqli_query($conn, $sql)) {
        $message = "Doctor updated successfully!";
        $messageType = "success";
        $editDoctor = null; // Clear edit mode
    } else {
        $message = "Error: " . mysqli_error($conn);
        $messageType = "error";
    }
}

// Handle Delete Doctor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $docID = intval($_POST['docID']);
    
    // Check if doctor has consultations
    $check = mysqli_query($conn, "SELECT COUNT(*) as count FROM Consultation WHERE docID = $docID");
    $row = mysqli_fetch_assoc($check);
    
    if ($row['count'] > 0) {
        $message = "Cannot delete doctor! This doctor has consultation records. Please delete consultations first.";
        $messageType = "error";
    } else {
        $sql = "DELETE FROM Doctor WHERE docID = $docID";
        if (mysqli_query($conn, $sql)) {
            $message = "Doctor deleted successfully!";
            $messageType = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $messageType = "error";
        }
    }
}

// Handle Edit - Get doctor data
if (isset($_GET['edit'])) {
    $docID = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM Doctor WHERE docID = $docID");
    $editDoctor = mysqli_fetch_assoc($result);
}

// Handle Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$doctors = [];

if (!empty($search)) {
    $sql = "SELECT * FROM Doctor WHERE docID LIKE '%$search%' 
            OR docFName LIKE '%$search%' OR docLName LIKE '%$search%' 
            OR docSpecial LIKE '%$search%' ORDER BY docLName, docFName";
} else {
    $sql = "SELECT * FROM Doctor ORDER BY docLName, docFName";
}

$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors Management - Clinic System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Doctors Management</h1>
        <a href="index.php" class="back-button">← Back to Menu</a>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Add/Edit Form -->
        <div class="form-container">
            <h2><?php echo $editDoctor ? 'Update Doctor' : 'Add New Doctor'; ?></h2>
            <form method="POST" action="doctors.php">
                <input type="hidden" name="action" value="<?php echo $editDoctor ? 'update' : 'add'; ?>">
                
                <div class="form-group">
                    <label>Doctor ID (License Number): *</label>
                    <input type="number" name="docID" 
                           value="<?php echo $editDoctor ? htmlspecialchars($editDoctor['docID']) : ''; ?>" 
                           required <?php echo $editDoctor ? 'readonly' : ''; ?>>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name: *</label>
                        <input type="text" name="docFName" 
                               value="<?php echo $editDoctor ? htmlspecialchars($editDoctor['docFName']) : ''; ?>" 
                               required>
                    </div>
                    <div class="form-group">
                        <label>Last Name: *</label>
                        <input type="text" name="docLName" 
                               value="<?php echo $editDoctor ? htmlspecialchars($editDoctor['docLName']) : ''; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Address:</label>
                    <input type="text" name="docAddress" 
                           value="<?php echo $editDoctor ? htmlspecialchars($editDoctor['docAddress']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Specialization: *</label>
                    <input type="text" name="docSpecial" 
                           value="<?php echo $editDoctor ? htmlspecialchars($editDoctor['docSpecial']) : ''; ?>" 
                           required>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <?php echo $editDoctor ? 'Update Doctor' : 'Add Doctor'; ?>
                </button>
                <?php if ($editDoctor): ?>
                    <a href="doctors.php" class="btn btn-info">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Search Section -->
        <div class="search-section">
            <h3>Search Doctors</h3>
            <form method="GET" action="doctors.php" class="search-form">
                <div class="form-group">
                    <input type="text" name="search" placeholder="Search by ID, Name, or Specialization..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="doctors.php" class="btn btn-info">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Doctors List -->
        <h2>Doctors List <?php echo !empty($search) ? '(Search Results)' : ''; ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Doctor ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Specialization</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($doctors)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No doctors found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($doctors as $doc): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($doc['docID']); ?></td>
                            <td><?php echo htmlspecialchars($doc['docFName'] . ' ' . $doc['docLName']); ?></td>
                            <td><?php echo htmlspecialchars($doc['docAddress']); ?></td>
                            <td><?php echo htmlspecialchars($doc['docSpecial']); ?></td>
                            <td class="action-buttons">
                                <a href="doctors.php?edit=<?php echo $doc['docID']; ?>" class="btn btn-warning">Update</a>
                                <form method="POST" action="doctors.php" style="display: inline;" 
                                      onsubmit="return confirm('Are you sure you want to delete this doctor?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="docID" value="<?php echo $doc['docID']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="count-display">
            Total Doctors: <?php echo count($doctors); ?>
        </div>
    </div>
</body>
</html>

