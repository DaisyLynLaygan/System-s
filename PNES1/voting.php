<?php
/**
 * Voting/Votation UI Module
 * Allows voters to vote for candidates in each position
 * Requirements:
 * - Voter must be active
 * - Voter must login using voterID and voterPass
 * - Number of voted candidates must be <= numOfPositions per position
 * - Voter must NOT be allowed to vote again (voted = 'No')
 */
require_once 'config.php';

// Check if voter is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'voter') {
    header('Location: index.php');
    exit();
}

$conn = getDBConnection();
$voterID = $_SESSION['voterID'];
$message = '';
$message_type = '';

// Get voter information
$voter_query = "SELECT * FROM voters WHERE voterID = '$voterID'";
$voter_result = mysqli_query($conn, $voter_query);
$voter = mysqli_fetch_assoc($voter_result);

// Check if voter is active
if ($voter['voterStat'] != 'Active') {
    session_destroy();
    header('Location: index.php?error=Your account is inactive');
    exit();
}

// Check if voter has already voted
if ($voter['voted'] == 'Yes') {
    $message = 'You have already voted! You cannot vote again.';
    $message_type = 'error';
    $can_vote = false;
} else {
    $can_vote = true;
}

// Handle vote submission
if (isset($_POST['submit_vote']) && $can_vote) {
    // Get all active positions
    $pos_query = "SELECT * FROM positions WHERE posStat = 'Active' ORDER BY posID";
    $pos_result = mysqli_query($conn, $pos_query);
    
    $has_error = false;
    $error_msg = '';
    
    // Validate votes
    while ($position = mysqli_fetch_assoc($pos_result)) {
        $posID = $position['posID'];
        $numOfPositions = $position['numOfPositions'];
        
        // Get selected candidates for this position
        $selected_candidates = isset($_POST['position_' . $posID]) ? $_POST['position_' . $posID] : array();
        
        // Check if number of votes exceeds allowed positions
        if (count($selected_candidates) > $numOfPositions) {
            $has_error = true;
            $error_msg = "You can only vote for {$numOfPositions} candidate(s) for {$position['posName']}";
            break;
        }
    }
    
    if (!$has_error) {
        // Start transaction (if supported) or process votes
        mysqli_autocommit($conn, false);
        
        $all_success = true;
        
        // Reset position result pointer
        mysqli_data_seek($pos_result, 0);
        
        // Insert votes
        while ($position = mysqli_fetch_assoc($pos_result)) {
            $posID = $position['posID'];
            $selected_candidates = isset($_POST['position_' . $posID]) ? $_POST['position_' . $posID] : array();
            
            foreach ($selected_candidates as $candID) {
                $candID = intval($candID);
                $posID_escaped = intval($posID);
                $voterID_escaped = mysqli_real_escape_string($conn, $voterID);
                
                // Check if vote already exists (prevent duplicates)
                $check_query = "SELECT * FROM votes WHERE posID = $posID_escaped AND voterID = '$voterID_escaped' AND candID = $candID";
                $check_result = mysqli_query($conn, $check_query);
                
                if (mysqli_num_rows($check_result) == 0) {
                    $insert_query = "INSERT INTO votes (posID, voterID, candID) VALUES ($posID_escaped, '$voterID_escaped', $candID)";
                    if (!mysqli_query($conn, $insert_query)) {
                        $all_success = false;
                        break 2;
                    }
                }
            }
        }
        
        if ($all_success) {
            // Update voter's voted status
            $update_query = "UPDATE voters SET voted = 'Yes' WHERE voterID = '$voterID'";
            if (mysqli_query($conn, $update_query)) {
                mysqli_commit($conn);
                $message = 'Your vote has been submitted successfully! Thank you for voting.';
                $message_type = 'success';
                $can_vote = false;
                // Refresh voter data
                $voter['voted'] = 'Yes';
            } else {
                mysqli_rollback($conn);
                $message = 'Error updating voter status: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        } else {
            mysqli_rollback($conn);
            $message = 'Error submitting votes: ' . mysqli_error($conn);
            $message_type = 'error';
        }
        
        mysqli_autocommit($conn, true);
    } else {
        $message = $error_msg;
        $message_type = 'error';
    }
}

// Get all active positions with their candidates
$positions_query = "SELECT * FROM positions WHERE posStat = 'Active' ORDER BY posID";
$positions_result = mysqli_query($conn, $positions_query);
$positions = array();

while ($position = mysqli_fetch_assoc($positions_result)) {
    $posID = $position['posID'];
    
    // Get active candidates for this position
    $candidates_query = "SELECT * FROM candidates WHERE posID = $posID AND candStat = 'Active' ORDER BY candLName, candName";
    $candidates_result = mysqli_query($conn, $candidates_query);
    $candidates = array();
    
    while ($candidate = mysqli_fetch_assoc($candidates_result)) {
        $candidates[] = $candidate;
    }
    
    $position['candidates'] = $candidates;
    $positions[] = $position;
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting - Election System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .header {
            background: #667eea;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .voting-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .position-block {
            margin-bottom: 30px;
            padding: 20px;
            border: 2px solid #667eea;
            border-radius: 10px;
            background: #f9f9f9;
        }
        .position-title {
            color: #667eea;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .position-info {
            color: #666;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .candidate-item {
            margin: 10px 0;
            padding: 15px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }
        .candidate-item:hover {
            background: #f0f0f0;
        }
        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 15px;
            cursor: pointer;
        }
        .candidate-name {
            font-size: 16px;
            color: #333;
        }
        .btn {
            padding: 15px 40px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            margin-top: 20px;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-primary:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .voter-info {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🗳️ Voting - Election System</h1>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="container">
        <div class="voter-info">
            <strong>Voter:</strong> <?php echo htmlspecialchars($voter['voterFName'] . ' ' . $voter['voterLName']); ?> 
            (ID: <?php echo htmlspecialchars($voterID); ?>)
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($can_vote): ?>
            <form method="POST" action="" onsubmit="return validateVotes()">
                <?php foreach ($positions as $position): ?>
                    <div class="position-block">
                        <div class="position-title"><?php echo htmlspecialchars($position['posName']); ?></div>
                        <div class="position-info">
                            Select up to <strong><?php echo $position['numOfPositions']; ?></strong> candidate(s)
                        </div>
                        
                        <?php if (empty($position['candidates'])): ?>
                            <p style="color: #999;">No candidates available for this position.</p>
                        <?php else: ?>
                            <?php foreach ($position['candidates'] as $candidate): ?>
                                <div class="candidate-item">
                                    <input type="checkbox" 
                                           name="position_<?php echo $position['posID']; ?>[]" 
                                           value="<?php echo $candidate['candID']; ?>"
                                           data-position="<?php echo $position['posID']; ?>"
                                           data-max="<?php echo $position['numOfPositions']; ?>"
                                           class="vote-checkbox">
                                    <span class="candidate-name">
                                        <?php echo htmlspecialchars($candidate['candName'] . ' ' . $candidate['candMName'] . ' ' . $candidate['candLName']); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                
                <button type="submit" name="submit_vote" class="btn btn-primary">Submit Vote</button>
            </form>
        <?php else: ?>
            <div class="voting-section">
                <h2 style="text-align: center; color: #667eea;">You have already voted!</h2>
                <p style="text-align: center; margin-top: 20px;">Thank you for participating in the election.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Validate votes - ensure max selections per position
        function validateVotes() {
            var checkboxes = document.querySelectorAll('.vote-checkbox');
            var positionCounts = {};
            
            // Count selected votes per position
            checkboxes.forEach(function(checkbox) {
                if (checkbox.checked) {
                    var posID = checkbox.getAttribute('data-position');
                    if (!positionCounts[posID]) {
                        positionCounts[posID] = 0;
                    }
                    positionCounts[posID]++;
                }
            });
            
            // Check if any position exceeds max
            for (var posID in positionCounts) {
                var checkbox = document.querySelector('[data-position="' + posID + '"]');
                var max = parseInt(checkbox.getAttribute('data-max'));
                if (positionCounts[posID] > max) {
                    alert('You can only select ' + max + ' candidate(s) for this position!');
                    return false;
                }
            }
            
            return confirm('Are you sure you want to submit your vote? You cannot change it after submission.');
        }
        
        // Prevent selecting more than max per position
        document.addEventListener('DOMContentLoaded', function() {
            var checkboxes = document.querySelectorAll('.vote-checkbox');
            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    var posID = this.getAttribute('data-position');
                    var max = parseInt(this.getAttribute('data-max'));
                    var checked = document.querySelectorAll('[data-position="' + posID + '"]:checked');
                    
                    if (checked.length > max) {
                        alert('You can only select ' + max + ' candidate(s) for this position!');
                        this.checked = false;
                    }
                });
            });
        });
    </script>
</body>
</html>

