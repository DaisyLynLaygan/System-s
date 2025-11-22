<?php
/**
 * Consultations Inquiry Module
 * 5 Search Queries with COUNT aggregate function
 */
require_once 'config.php';

$results = [];
$queryType = isset($_GET['query']) ? $_GET['query'] : '';
$count = 0;

// Query 1: Display all Doctors with a particular/specified specialization
if ($queryType == '1' && isset($_GET['specialization']) && !empty($_GET['specialization'])) {
    $specialization = mysqli_real_escape_string($conn, $_GET['specialization']);
    $sql = "SELECT * FROM Doctor WHERE docSpecial LIKE '%$specialization%' ORDER BY docLName, docFName";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
    $count = count($results);
}

// Query 2: Display all Patients from age [blank] to age [blank]
if ($queryType == '2' && isset($_GET['ageFrom']) && isset($_GET['ageTo'])) {
    $ageFrom = intval($_GET['ageFrom']);
    $ageTo = intval($_GET['ageTo']);
    
    $sql = "SELECT *, YEAR(CURDATE()) - YEAR(patDate) as age 
            FROM Patient 
            WHERE patDate IS NOT NULL 
            AND (YEAR(CURDATE()) - YEAR(patDate)) BETWEEN $ageFrom AND $ageTo
            ORDER BY patLName, patFName";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
    $count = count($results);
}

// Query 3: Display all consultations related to a particular/specified patient ID
if ($queryType == '3' && isset($_GET['patientID']) && !empty($_GET['patientID'])) {
    $patientID = intval($_GET['patientID']);
    $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName, d.docSpecial
            FROM Consultation c
            JOIN Patient p ON c.patID = p.patID
            JOIN Doctor d ON c.docID = d.docID
            WHERE c.patID = $patientID
            ORDER BY c.consDate DESC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
    $count = count($results);
}

// Query 4: Display all consultations related to a particular/specified doctor ID
if ($queryType == '4' && isset($_GET['doctorID']) && !empty($_GET['doctorID'])) {
    $doctorID = intval($_GET['doctorID']);
    $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName, d.docSpecial
            FROM Consultation c
            JOIN Patient p ON c.patID = p.patID
            JOIN Doctor d ON c.docID = d.docID
            WHERE c.docID = $doctorID
            ORDER BY c.consDate DESC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
    $count = count($results);
}

// Query 5: Display all Consultations from specified date [blank] to date [blank]
if ($queryType == '5' && isset($_GET['dateFrom']) && isset($_GET['dateTo'])) {
    $dateFrom = mysqli_real_escape_string($conn, $_GET['dateFrom']);
    $dateTo = mysqli_real_escape_string($conn, $_GET['dateTo']);
    
    $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName, d.docSpecial
            FROM Consultation c
            JOIN Patient p ON c.patID = p.patID
            JOIN Doctor d ON c.docID = d.docID
            WHERE DATE(c.consDate) BETWEEN '$dateFrom' AND '$dateTo'
            ORDER BY c.consDate DESC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
    $count = count($results);
}

// Get all doctors and patients for dropdowns
$allDoctors = [];
$result = mysqli_query($conn, "SELECT * FROM Doctor ORDER BY docLName, docFName");
while ($row = mysqli_fetch_assoc($result)) {
    $allDoctors[] = $row;
}

$allPatients = [];
$result = mysqli_query($conn, "SELECT * FROM Patient ORDER BY patLName, patFName");
while ($row = mysqli_fetch_assoc($result)) {
    $allPatients[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultations Inquiry - Clinic System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Consultations Inquiry</h1>
        <a href="index.php" class="back-button">← Back to Menu</a>
        
        <div class="menu-section">
            <h2>Select Inquiry Type</h2>
            
            <!-- Query 1: Doctors by Specialization -->
            <div class="form-container" style="margin-bottom: 20px;">
                <h3>1. Search Doctors by Specialization</h3>
                <form method="GET" action="inquiry.php" class="search-form">
                    <input type="hidden" name="query" value="1">
                    <div class="form-group">
                        <input type="text" name="specialization" placeholder="Enter specialization (e.g., Cardiology)" 
                               value="<?php echo isset($_GET['specialization']) ? htmlspecialchars($_GET['specialization']) : ''; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            
            <!-- Query 2: Patients by Age Range -->
            <div class="form-container" style="margin-bottom: 20px;">
                <h3>2. Search Patients by Age Range</h3>
                <form method="GET" action="inquiry.php" class="search-form">
                    <input type="hidden" name="query" value="2">
                    <div class="form-group">
                        <input type="number" name="ageFrom" placeholder="From Age" 
                               value="<?php echo isset($_GET['ageFrom']) ? htmlspecialchars($_GET['ageFrom']) : ''; ?>" 
                               min="0" required>
                    </div>
                    <div class="form-group">
                        <input type="number" name="ageTo" placeholder="To Age" 
                               value="<?php echo isset($_GET['ageTo']) ? htmlspecialchars($_GET['ageTo']) : ''; ?>" 
                               min="0" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            
            <!-- Query 3: Consultations by Patient ID -->
            <div class="form-container" style="margin-bottom: 20px;">
                <h3>3. Search Consultations by Patient ID</h3>
                <form method="GET" action="inquiry.php" class="search-form">
                    <input type="hidden" name="query" value="3">
                    <div class="form-group">
                        <select name="patientID" required>
                            <option value="">Select Patient</option>
                            <?php foreach ($allPatients as $pat): ?>
                                <option value="<?php echo $pat['patID']; ?>" 
                                        <?php echo (isset($_GET['patientID']) && $_GET['patientID'] == $pat['patID']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($pat['patID'] . ' - ' . $pat['patFName'] . ' ' . $pat['patLName']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            
            <!-- Query 4: Consultations by Doctor ID -->
            <div class="form-container" style="margin-bottom: 20px;">
                <h3>4. Search Consultations by Doctor ID</h3>
                <form method="GET" action="inquiry.php" class="search-form">
                    <input type="hidden" name="query" value="4">
                    <div class="form-group">
                        <select name="doctorID" required>
                            <option value="">Select Doctor</option>
                            <?php foreach ($allDoctors as $doc): ?>
                                <option value="<?php echo $doc['docID']; ?>" 
                                        <?php echo (isset($_GET['doctorID']) && $_GET['doctorID'] == $doc['docID']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($doc['docID'] . ' - Dr. ' . $doc['docFName'] . ' ' . $doc['docLName'] . ' (' . $doc['docSpecial'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            
            <!-- Query 5: Consultations by Date Range -->
            <div class="form-container" style="margin-bottom: 20px;">
                <h3>5. Search Consultations by Date Range</h3>
                <form method="GET" action="inquiry.php" class="search-form">
                    <input type="hidden" name="query" value="5">
                    <div class="form-group">
                        <input type="date" name="dateFrom" 
                               value="<?php echo isset($_GET['dateFrom']) ? htmlspecialchars($_GET['dateFrom']) : ''; ?>" 
                               required>
                    </div>
                    <div class="form-group">
                        <input type="date" name="dateTo" 
                               value="<?php echo isset($_GET['dateTo']) ? htmlspecialchars($_GET['dateTo']) : ''; ?>" 
                               required>
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        </div>
        
        <!-- Display Results -->
        <?php if ($queryType && !empty($results)): ?>
            <div class="menu-section">
                <h2>Search Results</h2>
                
                <?php if ($queryType == '1'): ?>
                    <!-- Query 1 Results: Doctors by Specialization -->
                    <table>
                        <thead>
                            <tr>
                                <th>Doctor ID</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Specialization</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $doc): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($doc['docID']); ?></td>
                                    <td><?php echo htmlspecialchars($doc['docFName'] . ' ' . $doc['docLName']); ?></td>
                                    <td><?php echo htmlspecialchars($doc['docAddress']); ?></td>
                                    <td><?php echo htmlspecialchars($doc['docSpecial']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                <?php elseif ($queryType == '2'): ?>
                    <!-- Query 2 Results: Patients by Age -->
                    <table>
                        <thead>
                            <tr>
                                <th>Patient ID</th>
                                <th>Name</th>
                                <th>Birth Date</th>
                                <th>Age</th>
                                <th>Telephone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $pat): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($pat['patID']); ?></td>
                                    <td><?php echo htmlspecialchars($pat['patFName'] . ' ' . $pat['patLName']); ?></td>
                                    <td><?php echo htmlspecialchars($pat['patDate']); ?></td>
                                    <td><?php echo htmlspecialchars($pat['age']); ?></td>
                                    <td><?php echo htmlspecialchars($pat['patTelNo']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                <?php elseif ($queryType == '3' || $queryType == '4' || $queryType == '5'): ?>
                    <!-- Query 3, 4, 5 Results: Consultations -->
                    <table>
                        <thead>
                            <tr>
                                <th>Consultation ID</th>
                                <th>Date/Time</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Specialization</th>
                                <th>Diagnosis</th>
                                <th>Prescription</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $cons): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($cons['consID']); ?></td>
                                    <td><?php echo date('M d, Y h:i A', strtotime($cons['consDate'])); ?></td>
                                    <td><?php echo htmlspecialchars($cons['patFName'] . ' ' . $cons['patLName']); ?></td>
                                    <td><?php echo htmlspecialchars('Dr. ' . $cons['docFName'] . ' ' . $cons['docLName']); ?></td>
                                    <td><?php echo htmlspecialchars($cons['docSpecial']); ?></td>
                                    <td><?php echo htmlspecialchars($cons['diagnosis']); ?></td>
                                    <td><?php echo htmlspecialchars($cons['prescription']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
                
                <div class="count-display">
                    COUNT: <?php echo $count; ?> record(s) found
                </div>
            </div>
        <?php elseif ($queryType && empty($results)): ?>
            <div class="alert alert-info">
                No records found for the specified criteria.
            </div>
            <div class="count-display">
                COUNT: 0 record(s) found
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

