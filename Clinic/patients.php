<?php
/**
 * Patients Management Module
 * Add, Search/Update, Search/Delete, View Patients
 */
require_once 'config.php';

$message = '';
$messageType = '';
$editPatient = null;

// Handle Add Patient
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $patID = intval($_POST['patID']);
    $patFName = mysqli_real_escape_string($conn, $_POST['patFName']);
    $patLName = mysqli_real_escape_string($conn, $_POST['patLName']);
    $patDate = $_POST['patDate'];
    $patTelNo = mysqli_real_escape_string($conn, $_POST['patTelNo']);
    
    // Check if patID already exists
    $check = mysqli_query($conn, "SELECT * FROM Patient WHERE patID = $patID");
    if (mysqli_num_rows($check) > 0) {
        $message = "Patient ID already exists!";
        $messageType = "error";
    } else {
        $sql = "INSERT INTO Patient (patID, patFName, patLName, patDate, patTelNo) 
                VALUES ($patID, '$patFName', '$patLName', '$patDate', '$patTelNo')";
        if (mysqli_query($conn, $sql)) {
            $message = "Patient added successfully!";
            $messageType = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $messageType = "error";
        }
    }
}

// Handle Update Patient
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
    $patID = intval($_POST['patID']);
    $patFName = mysqli_real_escape_string($conn, $_POST['patFName']);
    $patLName = mysqli_real_escape_string($conn, $_POST['patLName']);
    $patDate = $_POST['patDate'];
    $patTelNo = mysqli_real_escape_string($conn, $_POST['patTelNo']);
    
    $sql = "UPDATE Patient SET patFName='$patFName', patLName='$patLName', 
            patDate='$patDate', patTelNo='$patTelNo' WHERE patID=$patID";
    if (mysqli_query($conn, $sql)) {
        $message = "Patient updated successfully!";
        $messageType = "success";
        $editPatient = null;
    } else {
        $message = "Error: " . mysqli_error($conn);
        $messageType = "error";
    }
}

// Handle Delete Patient
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $patID = intval($_POST['patID']);
    
    // Check if patient has consultations
    $check = mysqli_query($conn, "SELECT COUNT(*) as count FROM Consultation WHERE patID = $patID");
    $row = mysqli_fetch_assoc($check);
    
    if ($row['count'] > 0) {
        $message = "Cannot delete patient! This patient has consultation records. Please delete consultations first.";
        $messageType = "error";
    } else {
        $sql = "DELETE FROM Patient WHERE patID = $patID";
        if (mysqli_query($conn, $sql)) {
            $message = "Patient deleted successfully!";
            $messageType = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $messageType = "error";
        }
    }
}

// Handle Edit - Get patient data
if (isset($_GET['edit'])) {
    $patID = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM Patient WHERE patID = $patID");
    $editPatient = mysqli_fetch_assoc($result);
}

// Handle Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$patients = [];

if (!empty($search)) {
    $sql = "SELECT * FROM Patient WHERE patID LIKE '%$search%' 
            OR patFName LIKE '%$search%' OR patLName LIKE '%$search%' 
            OR patTelNo LIKE '%$search%' ORDER BY patLName, patFName";
} else {
    $sql = "SELECT * FROM Patient ORDER BY patLName, patFName";
}

$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    // Calculate age from birth date
    if ($row['patDate']) {
        $birthDate = new DateTime($row['patDate']);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        $row['age'] = $age;
    } else {
        $row['age'] = 'N/A';
    }
    $patients[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients Management - Clinic System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Patients Management</h1>
        <a href="index.php" class="back-button">← Back to Menu</a>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Add/Edit Form -->
        <div class="form-container">
            <h2><?php echo $editPatient ? 'Update Patient' : 'Add New Patient'; ?></h2>
            <form method="POST" action="patients.php">
                <input type="hidden" name="action" value="<?php echo $editPatient ? 'update' : 'add'; ?>">
                
                <div class="form-group">
                    <label>Patient ID: *</label>
                    <input type="number" name="patID" 
                           value="<?php echo $editPatient ? htmlspecialchars($editPatient['patID']) : ''; ?>" 
                           required <?php echo $editPatient ? 'readonly' : ''; ?>>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name: *</label>
                        <input type="text" name="patFName" 
                               value="<?php echo $editPatient ? htmlspecialchars($editPatient['patFName']) : ''; ?>" 
                               required>
                    </div>
                    <div class="form-group">
                        <label>Last Name: *</label>
                        <input type="text" name="patLName" 
                               value="<?php echo $editPatient ? htmlspecialchars($editPatient['patLName']) : ''; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Birth Date: *</label>
                        <input type="date" name="patDate" 
                               value="<?php echo $editPatient ? htmlspecialchars($editPatient['patDate']) : ''; ?>" 
                               required>
                    </div>
                    <div class="form-group">
                        <label>Telephone Number:</label>
                        <input type="text" name="patTelNo" 
                               value="<?php echo $editPatient ? htmlspecialchars($editPatient['patTelNo']) : ''; ?>">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <?php echo $editPatient ? 'Update Patient' : 'Add Patient'; ?>
                </button>
                <?php if ($editPatient): ?>
                    <a href="patients.php" class="btn btn-info">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Search Section -->
        <div class="search-section">
            <h3>Search Patients</h3>
            <form method="GET" action="patients.php" class="search-form">
                <div class="form-group">
                    <input type="text" name="search" placeholder="Search by ID, Name, or Phone..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="patients.php" class="btn btn-info">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Patients List -->
        <h2>Patients List <?php echo !empty($search) ? '(Search Results)' : ''; ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Patient ID</th>
                    <th>Name</th>
                    <th>Birth Date</th>
                    <th>Age</th>
                    <th>Telephone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($patients)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No patients found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($patients as $pat): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($pat['patID']); ?></td>
                            <td><?php echo htmlspecialchars($pat['patFName'] . ' ' . $pat['patLName']); ?></td>
                            <td><?php echo htmlspecialchars($pat['patDate']); ?></td>
                            <td><?php echo $pat['age']; ?></td>
                            <td><?php echo htmlspecialchars($pat['patTelNo']); ?></td>
                            <td class="action-buttons">
                                <a href="patients.php?edit=<?php echo $pat['patID']; ?>" class="btn btn-warning">Update</a>
                                <form method="POST" action="patients.php" style="display: inline;" 
                                      onsubmit="return confirm('Are you sure you want to delete this patient?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="patID" value="<?php echo $pat['patID']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="count-display">
            Total Patients: <?php echo count($patients); ?>
        </div>
    </div>
</body>
</html>

