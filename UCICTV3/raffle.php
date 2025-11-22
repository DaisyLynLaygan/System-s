<?php
/**
 * Admin Raffle Management
 * Only accessible by admins
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

$winners = [];
$message = '';
$messageType = '';

// Handle raffle draw
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['draw'])) {
    $selectedCampuses = isset($_POST['campuses']) ? $_POST['campuses'] : [];
    $numWinners = isset($_POST['numWinners']) ? intval($_POST['numWinners']) : 1;
    
    if (empty($selectedCampuses)) {
        $message = "Please select at least one campus!";
        $messageType = "error";
    } elseif ($numWinners < 1) {
        $message = "Number of winners must be at least 1!";
        $messageType = "error";
    } else {
        // Build query for selected campuses
        $placeholders = str_repeat('?,', count($selectedCampuses) - 1) . '?';
        $stmt = $conn->prepare("SELECT * FROM registration WHERE campus IN ($placeholders) AND attended = 'Yes'");
        $stmt->execute($selectedCampuses);
        $eligibleStudents = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($eligibleStudents)) {
            $message = "No eligible students found (must have attended) for selected campuses!";
            $messageType = "error";
        } elseif (count($eligibleStudents) < $numWinners) {
            $message = "Not enough eligible students! Only " . count($eligibleStudents) . " student(s) found, but you requested " . $numWinners . " winner(s).";
            $messageType = "error";
        } else {
            // Randomly select winners (no duplicates)
            $selectedIndices = [];
            $winners = [];
            
            // Shuffle array to randomize
            shuffle($eligibleStudents);
            
            // Select unique winners
            for ($i = 0; $i < $numWinners && $i < count($eligibleStudents); $i++) {
                $winners[] = $eligibleStudents[$i];
            }
        }
    }
}

// Get default selected campuses from POST or set all
$selectedCampuses = isset($_POST['campuses']) ? $_POST['campuses'] : ['Main', 'Banilad', 'LM'];
$numWinners = isset($_POST['numWinners']) ? intval($_POST['numWinners']) : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raffle (Admin) - UC ICT Congress v3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Set filters here: | <a href="admin_dashboard.php" class="back-button">Back to Menu</a></h1>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="raffle.php">
            <div class="filter-section">
                <h3 style="margin-bottom: 15px;">Select Campuses:</h3>
                <label>
                    <input type="checkbox" name="campuses[]" value="Main" <?php echo in_array('Main', $selectedCampuses) ? 'checked' : ''; ?>>
                    Main
                </label>
                <label>
                    <input type="checkbox" name="campuses[]" value="Banilad" <?php echo in_array('Banilad', $selectedCampuses) ? 'checked' : ''; ?>>
                    Banilad
                </label>
                <label>
                    <input type="checkbox" name="campuses[]" value="LM" <?php echo in_array('LM', $selectedCampuses) ? 'checked' : ''; ?>>
                    LM
                </label>
                <label>
                    <input type="checkbox" name="campuses[]" value="Pardo" <?php echo in_array('Pardo', $selectedCampuses) ? 'checked' : ''; ?>>
                    Pardo
                </label>
            </div>
            
            <div style="margin: 20px 0;">
                <label style="display: block; margin-bottom: 10px; font-weight: bold;">
                    Number of Winners:
                </label>
                <select name="numWinners" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $numWinners == $i ? 'selected' : ''; ?>>
                            <?php echo $i; ?> Winner<?php echo $i > 1 ? 's' : ''; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <button type="submit" name="draw" class="btn btn-warning" style="font-size: 18px; padding: 15px 30px;">
                Reveal the Lucky Winner<?php echo $numWinners > 1 ? 's' : ''; ?>!
            </button>
        </form>
        
        <?php if (!empty($winners)): ?>
            <div class="raffle-result" style="margin-top: 30px; padding: 20px; background: #fff3cd; border-radius: 10px; border: 2px solid #ffc107;">
                <h3 style="color: #856404; text-align: center; margin-bottom: 20px;">
                    🎉 CONGRATULATIONS!!! 🎉
                </h3>
                <?php foreach ($winners as $index => $winner): ?>
                    <div style="background: white; padding: 15px; margin-bottom: 15px; border-radius: 5px; border-left: 4px solid #ffc107;">
                        <h4 style="color: #667eea; margin-bottom: 10px;">Winner #<?php echo $index + 1; ?></h4>
                        <p><strong>ID#:</strong> <?php echo htmlspecialchars($winner['idNum']); ?></p>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($winner['studLName'] . ', ' . $winner['studFName']); ?></p>
                        <p><strong>Campus:</strong> <?php echo htmlspecialchars($winner['campus']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
