<?php
/**
 * Compatibility Checker
 * Checks if the server meets the requirements for this system
 * Access this file directly to verify compatibility
 */

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>System Compatibility Check</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 40px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
        }
        .check-item {
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .check-pass {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .check-fail {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .check-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .status {
            font-weight: bold;
        }
        .summary {
            margin-top: 30px;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            font-size: 18px;
        }
        .summary.pass {
            background: #d4edda;
            color: #155724;
        }
        .summary.fail {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 System Compatibility Check</h1>";

// Minimum requirements
$min_php_version = '5.6.0';
$current_php_version = phpversion();
$php_ok = version_compare($current_php_version, $min_php_version, '>=');

// Check PHP version
echo "<div class='check-item " . ($php_ok ? "check-pass" : "check-fail") . "'>";
echo "<div>";
echo "<strong>PHP Version:</strong> " . $current_php_version . "<br>";
echo "<small>Required: " . $min_php_version . " or higher</small>";
echo "</div>";
echo "<div class='status'>" . ($php_ok ? "✓ PASS" : "✗ FAIL") . "</div>";
echo "</div>";

// Check MySQL extension
$mysql_ok = function_exists('mysqli_connect');
echo "<div class='check-item " . ($mysql_ok ? "check-pass" : "check-fail") . "'>";
echo "<div>";
echo "<strong>MySQL Extension:</strong> mysqli<br>";
echo "<small>Required for database connection</small>";
echo "</div>";
echo "<div class='status'>" . ($mysql_ok ? "✓ PASS" : "✗ FAIL") . "</div>";
echo "</div>";

// Check session support
$session_ok = function_exists('session_start');
echo "<div class='check-item " . ($session_ok ? "check-pass" : "check-fail") . "'>";
echo "<div>";
echo "<strong>Session Support:</strong><br>";
echo "<small>Required for user authentication</small>";
echo "</div>";
echo "<div class='status'>" . ($session_ok ? "✓ PASS" : "✗ FAIL") . "</div>";
echo "</div>";

// Try database connection
$db_ok = false;
$db_message = "";
if ($mysql_ok) {
    $test_conn = @mysqli_connect('localhost', 'root', '', 'election_db');
    if ($test_conn) {
        $db_ok = true;
        $db_message = "Connected successfully";
        mysqli_close($test_conn);
    } else {
        $db_message = "Connection failed: " . mysqli_connect_error() . "<br><small>Make sure MySQL is running and database 'election_db' exists</small>";
    }
} else {
    $db_message = "MySQL extension not available";
}

echo "<div class='check-item " . ($db_ok ? "check-pass" : "check-warning") . "'>";
echo "<div>";
echo "<strong>Database Connection:</strong><br>";
echo "<small>" . $db_message . "</small>";
echo "</div>";
echo "<div class='status'>" . ($db_ok ? "✓ PASS" : "⚠ CHECK") . "</div>";
echo "</div>";

// Check if config.php exists
$config_exists = file_exists('config.php');
echo "<div class='check-item " . ($config_exists ? "check-pass" : "check-fail") . "'>";
echo "<div>";
echo "<strong>Configuration File:</strong> config.php<br>";
echo "<small>Required for system operation</small>";
echo "</div>";
echo "<div class='status'>" . ($config_exists ? "✓ PASS" : "✗ FAIL") . "</div>";
echo "</div>";

// Check if SQL file exists
$sql_exists = file_exists('Election.sql');
echo "<div class='check-item " . ($sql_exists ? "check-pass" : "check-warning") . "'>";
echo "<div>";
echo "<strong>Database SQL File:</strong> Election.sql<br>";
echo "<small>Needed for initial database setup</small>";
echo "</div>";
echo "<div class='status'>" . ($sql_exists ? "✓ PASS" : "⚠ CHECK") . "</div>";
echo "</div>";

// Overall summary
$all_critical_ok = $php_ok && $mysql_ok && $session_ok && $config_exists;
echo "<div class='summary " . ($all_critical_ok ? "pass" : "fail") . "'>";
if ($all_critical_ok) {
    echo "✓ System is compatible! You can proceed with the installation.";
} else {
    echo "✗ System has compatibility issues. Please fix the errors above before proceeding.";
}
echo "</div>";

echo "<div style='margin-top: 30px; text-align: center;'>";
echo "<a href='index.php' style='display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
echo "</div>";

echo "</div>
</body>
</html>";
?>

