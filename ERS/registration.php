<?php
require_once 'config.php';

// Handle registration
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'register') {
    $partID = $_POST['partID'];
    $regDate = $_POST['regDate'];
    $regPMode = $_POST['regPMode'];
    
    // Get participant and event details to calculate fee
    $stmt = $conn->prepare("SELECT p.partDRate, e.evRFee FROM participants p JOIN events e ON p.evCode = e.evCode WHERE p.partID = ?");
    $stmt->bind_param("i", $partID);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $discountAmount = ($row['evRFee'] * $row['partDRate']) / 100;
        $regFPaid = $row['evRFee'] - $discountAmount;
        
        $stmt2 = $conn->prepare("INSERT INTO registration (partID, regDate, regFPaid, regPMode) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("isds", $partID, $regDate, $regFPaid, $regPMode);
        $stmt2->execute();
        $stmt2->close();
    }
    $stmt->close();
}

// Get participants for dropdown
$participants_result = $conn->query("SELECT p.partID, p.partFName, p.partLName, e.evName, e.evRFee, p.partDRate FROM participants p LEFT JOIN events e ON p.evCode = e.evCode ORDER BY p.partID");
$participants = [];
while ($row = $participants_result->fetch_assoc()) {
    $participants[] = $row;
}

// Get all registrations (latest to oldest)
$registrations_result = $conn->query("SELECT r.*, p.partFName, p.partLName, e.evName, e.evRFee, p.partDRate FROM registration r JOIN participants p ON r.partID = p.partID LEFT JOIN events e ON p.evCode = e.evCode ORDER BY r.regDate DESC, r.regCode DESC");
$registrations = [];
while ($row = $registrations_result->fetch_assoc()) {
    $registrations[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participant Registration</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .nav { margin-bottom: 20px; }
        .nav a { color: #667eea; text-decoration: none; padding: 10px 15px; background: #f0f0f0; border-radius: 5px; display: inline-block; margin-right: 10px; }
        .nav a:hover { background: #667eea; color: white; }
        .form-section { background: #f9f9f9; padding: 20px; border-radius: 5px; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-primary { background: #667eea; color: white; }
        .btn:hover { opacity: 0.9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .fee-display { background: #e8f5e9; padding: 15px; border-radius: 5px; margin-top: 10px; }
        .fee-display strong { color: #2e7d32; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Participant Registration</h1>
        <div class="nav">
            <a href="index.php">← Back to Home</a>
        </div>

        <!-- Registration Form -->
        <div class="form-section">
            <h2>Register Participant to Event</h2>
            <form method="POST" id="regForm">
                <input type="hidden" name="action" value="register">
                <div class="form-group">
                    <label>Select Participant:</label>
                    <select name="partID" id="partID" required onchange="calculateFee()">
                        <option value="">Select Participant</option>
                        <?php foreach ($participants as $participant): ?>
                            <option value="<?php echo $participant['partID']; ?>" 
                                    data-fee="<?php echo $participant['evRFee']; ?>" 
                                    data-discount="<?php echo $participant['partDRate']; ?>">
                                <?php echo htmlspecialchars($participant['partFName'] . ' ' . $participant['partLName'] . ' - ' . ($participant['evName'] ?? 'No Event')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Registration Date:</label>
                    <input type="date" name="regDate" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Payment Mode:</label>
                    <select name="regPMode" required>
                        <option value="Card">Card</option>
                        <option value="Cash">Cash</option>
                    </select>
                </div>
                <div class="fee-display" id="feeDisplay" style="display: none;">
                    <strong>Registration Fee Calculation:</strong><br>
                    <span id="feeDetails"></span>
                </div>
                <button type="submit" class="btn btn-primary">Register Participant</button>
            </form>
        </div>

        <!-- Registrations Table -->
        <h2>Registration Records (Latest to Oldest)</h2>
        <table>
            <thead>
                <tr>
                    <th>Registration Code</th>
                    <th>Participant</th>
                    <th>Event</th>
                    <th>Registration Date</th>
                    <th>Fee Paid</th>
                    <th>Payment Mode</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($registrations)): ?>
                    <tr><td colspan="6" style="text-align: center;">No registrations found</td></tr>
                <?php else: ?>
                    <?php foreach ($registrations as $reg): ?>
                        <tr>
                            <td><?php echo $reg['regCode']; ?></td>
                            <td><?php echo htmlspecialchars($reg['partFName'] . ' ' . $reg['partLName']); ?></td>
                            <td><?php echo htmlspecialchars($reg['evName'] ?? 'N/A'); ?></td>
                            <td><?php echo $reg['regDate']; ?></td>
                            <td>₱<?php echo number_format($reg['regFPaid'], 2); ?></td>
                            <td><?php echo htmlspecialchars($reg['regPMode']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        function calculateFee() {
            var select = document.getElementById('partID');
            var selectedOption = select.options[select.selectedIndex];
            var feeDisplay = document.getElementById('feeDisplay');
            var feeDetails = document.getElementById('feeDetails');
            
            if (selectedOption.value) {
                var fee = parseFloat(selectedOption.getAttribute('data-fee')) || 0;
                var discount = parseFloat(selectedOption.getAttribute('data-discount')) || 0;
                var discountAmount = (fee * discount) / 100;
                var finalFee = fee - discountAmount;
                
                feeDetails.innerHTML = 
                    'Original Fee: ₱' + fee.toFixed(2) + '<br>' +
                    'Discount Rate: ' + discount.toFixed(2) + '%<br>' +
                    'Discount Amount: ₱' + discountAmount.toFixed(2) + '<br>' +
                    '<strong>Fee to Pay: ₱' + finalFee.toFixed(2) + '</strong>';
                feeDisplay.style.display = 'block';
            } else {
                feeDisplay.style.display = 'none';
            }
        }
    </script>
</body>
</html>

