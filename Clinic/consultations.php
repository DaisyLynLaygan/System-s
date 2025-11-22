<?php
/**
 * Consultations Management Module
 * Add, Search/Update, Search/Delete, View Consultations
 */
require_once 'config.php';

$message = '';
$messageType = '';
$editConsultation = null;

// Handle Add Consultation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $patID = intval($_POST['patID']);
    $docID = intval($_POST['docID']);
    $consDate = $_POST['consDate'] . ' ' . $_POST['consTime'];
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);
    
    // Check if patient and doctor exist
    $checkPat = mysqli_query($conn, "SELECT * FROM Patient WHERE patID = $patID");
    $checkDoc = mysqli_query($conn, "SELECT * FROM Doctor WHERE docID = $docID");
    
    if (mysqli_num_rows($checkPat) == 0) {
        $message = "Patient ID not found!";
        $messageType = "error";
    } elseif (mysqli_num_rows($checkDoc) == 0) {
        $message = "Doctor ID not found!";
        $messageType = "error";
    } else {
        $sql = "INSERT INTO Consultation (patID, docID, consDate, diagnosis, prescription) 
                VALUES ($patID, $docID, '$consDate', '$diagnosis', '$prescription')";
        if (mysqli_query($conn, $sql)) {
            $message = "Consultation added successfully!";
            $messageType = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $messageType = "error";
        }
    }
}

// Handle Update Consultation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
    $consID = intval($_POST['consID']);
    $patID = intval($_POST['patID']);
    $docID = intval($_POST['docID']);
    $consDate = $_POST['consDate'] . ' ' . $_POST['consTime'];
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);
    
    $sql = "UPDATE Consultation SET patID=$patID, docID=$docID, consDate='$consDate', 
            diagnosis='$diagnosis', prescription='$prescription' WHERE consID=$consID";
    if (mysqli_query($conn, $sql)) {
        $message = "Consultation updated successfully!";
        $messageType = "success";
        $editConsultation = null;
    } else {
        $message = "Error: " . mysqli_error($conn);
        $messageType = "error";
    }
}

// Handle Delete Consultation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $consID = intval($_POST['consID']);
    
    $sql = "DELETE FROM Consultation WHERE consID = $consID";
    if (mysqli_query($conn, $sql)) {
        $message = "Consultation deleted successfully!";
        $messageType = "success";
    } else {
        $message = "Error: " . mysqli_error($conn);
        $messageType = "error";
    }
}

// Handle Edit - Get consultation data
if (isset($_GET['edit'])) {
    $consID = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM Consultation WHERE consID = $consID");
    $editConsultation = mysqli_fetch_assoc($result);
    if ($editConsultation) {
        // Split date and time
        $dateTime = new DateTime($editConsultation['consDate']);
        $editConsultation['consDateOnly'] = $dateTime->format('Y-m-d');
        $editConsultation['consTimeOnly'] = $dateTime->format('H:i');
    }
}

// Get all doctors and patients for dropdowns
$doctors = [];
$result = mysqli_query($conn, "SELECT * FROM Doctor ORDER BY docLName, docFName");
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}

$patients = [];
$result = mysqli_query($conn, "SELECT * FROM Patient ORDER BY patLName, patFName");
while ($row = mysqli_fetch_assoc($result)) {
    $patients[] = $row;
}

// Handle Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$consultations = [];

if (!empty($search)) {
    $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName, d.docSpecial
            FROM Consultation c
            JOIN Patient p ON c.patID = p.patID
            JOIN Doctor d ON c.docID = d.docID
            WHERE c.consID LIKE '%$search%' 
            OR p.patFName LIKE '%$search%' OR p.patLName LIKE '%$search%'
            OR d.docFName LIKE '%$search%' OR d.docLName LIKE '%$search%'
            OR c.diagnosis LIKE '%$search%'
            ORDER BY c.consDate DESC";
} else {
    $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName, d.docSpecial
            FROM Consultation c
            JOIN Patient p ON c.patID = p.patID
            JOIN Doctor d ON c.docID = d.docID
            ORDER BY c.consDate DESC";
}

$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $consultations[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultations Management - Clinic System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Consultations Management</h1>
        <a href="index.php" class="back-button">← Back to Menu</a>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Add/Edit Form -->
        <div class="form-container">
            <h2><?php echo $editConsultation ? 'Update Consultation' : 'Add New Consultation'; ?></h2>
            <form method="POST" action="consultations.php">
                <input type="hidden" name="action" value="<?php echo $editConsultation ? 'update' : 'add'; ?>">
                <?php if ($editConsultation): ?>
                    <input type="hidden" name="consID" value="<?php echo $editConsultation['consID']; ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Patient: *</label>
                        <select name="patID" required>
                            <option value="">Select Patient</option>
                            <?php foreach ($patients as $pat): ?>
                                <option value="<?php echo $pat['patID']; ?>" 
                                        <?php echo ($editConsultation && $editConsultation['patID'] == $pat['patID']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($pat['patID'] . ' - ' . $pat['patFName'] . ' ' . $pat['patLName']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Doctor: *</label>
                        <select name="docID" required>
                            <option value="">Select Doctor</option>
                            <?php foreach ($doctors as $doc): ?>
                                <option value="<?php echo $doc['docID']; ?>" 
                                        <?php echo ($editConsultation && $editConsultation['docID'] == $doc['docID']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($doc['docID'] . ' - Dr. ' . $doc['docFName'] . ' ' . $doc['docLName'] . ' (' . $doc['docSpecial'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Consultation Date: *</label>
                        <input type="date" name="consDate" 
                               value="<?php echo $editConsultation ? htmlspecialchars($editConsultation['consDateOnly']) : date('Y-m-d'); ?>" 
                               required>
                    </div>
                    <div class="form-group">
                        <label>Consultation Time: *</label>
                        <input type="time" name="consTime" 
                               value="<?php echo $editConsultation ? htmlspecialchars($editConsultation['consTimeOnly']) : date('H:i'); ?>" 
                               required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Diagnosis: *</label>
                    <textarea name="diagnosis" required><?php echo $editConsultation ? htmlspecialchars($editConsultation['diagnosis']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Prescription: *</label>
                    <textarea name="prescription" required><?php echo $editConsultation ? htmlspecialchars($editConsultation['prescription']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <?php echo $editConsultation ? 'Update Consultation' : 'Add Consultation'; ?>
                </button>
                <?php if ($editConsultation): ?>
                    <a href="consultations.php" class="btn btn-info">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Search Section -->
        <div class="search-section">
            <h3>Search Consultations</h3>
            <form method="GET" action="consultations.php" class="search-form">
                <div class="form-group">
                    <input type="text" name="search" placeholder="Search by ID, Patient, Doctor, or Diagnosis..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="consultations.php" class="btn btn-info">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Consultations List -->
        <h2>Consultations List <?php echo !empty($search) ? '(Search Results)' : ''; ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Consultation ID</th>
                    <th>Date/Time</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Specialization</th>
                    <th>Diagnosis</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($consultations)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No consultations found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($consultations as $cons): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($cons['consID']); ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($cons['consDate'])); ?></td>
                            <td><?php echo htmlspecialchars($cons['patFName'] . ' ' . $cons['patLName']); ?></td>
                            <td><?php echo htmlspecialchars('Dr. ' . $cons['docFName'] . ' ' . $cons['docLName']); ?></td>
                            <td><?php echo htmlspecialchars($cons['docSpecial']); ?></td>
                            <td><?php echo htmlspecialchars(substr($cons['diagnosis'], 0, 50)) . (strlen($cons['diagnosis']) > 50 ? '...' : ''); ?></td>
                            <td class="action-buttons">
                                <a href="consultations.php?edit=<?php echo $cons['consID']; ?>" class="btn btn-warning">Update</a>
                                <form method="POST" action="consultations.php" style="display: inline;" 
                                      onsubmit="return confirm('Are you sure you want to delete this consultation?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="consID" value="<?php echo $cons['consID']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="count-display">
            Total Consultations: <?php echo count($consultations); ?>
        </div>
    </div>
</body>
</html>

