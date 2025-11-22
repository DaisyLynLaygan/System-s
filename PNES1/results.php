<?php
/**
 * Election Results UI Module
 * Displays total votes and voting percentage per candidate per position
 */
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header('Location: index.php');
    exit();
}

$conn = getDBConnection();

// Get all active positions
$positions_query = "SELECT * FROM positions WHERE posStat = 'Active' ORDER BY posID";
$positions_result = mysqli_query($conn, $positions_query);
$positions = array();

while ($position = mysqli_fetch_assoc($positions_result)) {
    $posID = $position['posID'];
    
    // Get candidates for this position with vote counts
    $candidates_query = "SELECT c.*, 
                         COUNT(v.candID) as totalVotes,
                         (SELECT COUNT(*) FROM votes WHERE posID = $posID) as totalPositionVotes
                         FROM candidates c
                         LEFT JOIN votes v ON c.candID = v.candID AND v.posID = $posID
                         WHERE c.posID = $posID AND c.candStat = 'Active'
                         GROUP BY c.candID
                         ORDER BY totalVotes DESC, c.candLName";
    
    $candidates_result = mysqli_query($conn, $candidates_query);
    $candidates = array();
    
    $total_votes_for_position = 0;
    while ($candidate = mysqli_fetch_assoc($candidates_result)) {
        $candidate['totalVotes'] = intval($candidate['totalVotes']);
        $total_votes_for_position += $candidate['totalVotes'];
        $candidates[] = $candidate;
    }
    
    // Calculate percentages
    foreach ($candidates as &$candidate) {
        if ($total_votes_for_position > 0) {
            $candidate['percentage'] = round(($candidate['totalVotes'] / $total_votes_for_position) * 100, 2);
        } else {
            $candidate['percentage'] = 0;
        }
    }
    
    $position['candidates'] = $candidates;
    $position['totalVotes'] = $total_votes_for_position;
    $positions[] = $position;
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results - Election System</title>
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
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .results-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .position-title {
            color: #667eea;
            font-size: 28px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #667eea;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .total-votes {
            font-weight: bold;
            color: #667eea;
        }
        .percentage {
            color: #28a745;
            font-weight: bold;
        }
        .no-candidates {
            text-align: center;
            color: #999;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Election Results</h1>
        <a href="admin_dashboard.php">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <?php if (empty($positions)): ?>
            <div class="results-section">
                <p class="no-candidates">No positions found.</p>
            </div>
        <?php else: ?>
            <?php foreach ($positions as $position): ?>
                <div class="results-section">
                    <h2 class="position-title"><?php echo htmlspecialchars($position['posName']); ?></h2>
                    
                    <?php if (empty($position['candidates'])): ?>
                        <p class="no-candidates">No candidates for this position.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Candidate</th>
                                    <th>Total Votes</th>
                                    <th>Voting %</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($position['candidates'] as $candidate): ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($candidate['candName'] . ' ' . $candidate['candMName'] . ' ' . $candidate['candLName']); ?>
                                        </td>
                                        <td class="total-votes"><?php echo $candidate['totalVotes']; ?></td>
                                        <td class="percentage"><?php echo $candidate['percentage']; ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <p style="margin-top: 15px; color: #666;">
                            <strong>Total Votes for this Position:</strong> <?php echo $position['totalVotes']; ?>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>

