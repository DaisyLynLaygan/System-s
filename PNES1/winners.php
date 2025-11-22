<?php
/**
 * Election Winners UI Module
 * Displays winners per position with vote counts in descending order
 * For positions with more than 1 winner, shows top N winners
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
$winners = array();

while ($position = mysqli_fetch_assoc($positions_result)) {
    $posID = $position['posID'];
    $numOfPositions = $position['numOfPositions'];
    
    // Get top candidates for this position (winners)
    // Limit to numOfPositions (e.g., top 12 for senators)
    $winners_query = "SELECT c.*, 
                      COUNT(v.candID) as totalVotes
                      FROM candidates c
                      LEFT JOIN votes v ON c.candID = v.candID AND v.posID = $posID
                      WHERE c.posID = $posID AND c.candStat = 'Active'
                      GROUP BY c.candID
                      ORDER BY totalVotes DESC, c.candLName
                      LIMIT $numOfPositions";
    
    $winners_result = mysqli_query($conn, $winners_query);
    $position_winners = array();
    
    while ($winner = mysqli_fetch_assoc($winners_result)) {
        $winner['totalVotes'] = intval($winner['totalVotes']);
        $position_winners[] = $winner;
    }
    
    // Only add position if there are winners
    if (!empty($position_winners)) {
        $position['winners'] = $position_winners;
        $winners[] = $position;
    }
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Winners - Election System</title>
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
        .winners-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .winners-title {
            text-align: center;
            color: #667eea;
            font-size: 32px;
            margin-bottom: 30px;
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
        .winner-name {
            font-weight: bold;
            color: #333;
        }
        .total-votes {
            font-weight: bold;
            color: #28a745;
            font-size: 18px;
        }
        .position-header {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 20px;
            color: #667eea;
            font-weight: bold;
        }
        .no-winners {
            text-align: center;
            color: #999;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏆 Election Winners</h1>
        <a href="admin_dashboard.php">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <div class="winners-section">
            <h1 class="winners-title">🏆 Election Winners 🏆</h1>
            
            <?php if (empty($winners)): ?>
                <p class="no-winners">No winners found. No votes have been cast yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Elective Position</th>
                            <th>Winner</th>
                            <th>Total Votes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($winners as $position): ?>
                            <?php 
                            $first_winner = true;
                            foreach ($position['winners'] as $winner): 
                            ?>
                                <tr>
                                    <?php if ($first_winner): ?>
                                        <td rowspan="<?php echo count($position['winners']); ?>" 
                                            style="vertical-align: top; font-weight: bold; color: #667eea;">
                                            <?php echo htmlspecialchars($position['posName']); ?>
                                        </td>
                                        <?php $first_winner = false; ?>
                                    <?php endif; ?>
                                    <td class="winner-name">
                                        <?php echo htmlspecialchars($winner['candName'] . ' ' . $winner['candMName'] . ' ' . $winner['candLName']); ?>
                                    </td>
                                    <td class="total-votes"><?php echo $winner['totalVotes']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

