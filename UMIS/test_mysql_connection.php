<?php
// ============================================
// MySQL CONNECTION TESTER
// ============================================
// This file helps diagnose MySQL connection issues
// Go to: http://localhost/UMIS/test_mysql_connection.php

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>MySQL Connection Test</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .test-item {
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #ccc;
        }
        
        .success {
            background: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        
        .error {
            background: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        
        .info {
            background: #d1ecf1;
            border-left-color: #17a2b8;
            color: #0c5460;
        }
        
        .warning {
            background: #fff3cd;
            border-left-color: #ffc107;
            color: #856404;
        }
        
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 MySQL Connection Diagnostic Test</h1>";

// Test 1: Check if MySQL extension is loaded
echo "<h2 style='margin-top: 30px; margin-bottom: 15px;'>Test 1: PHP MySQL Extensions</h2>";

if (extension_loaded('pdo') && extension_loaded('pdo_mysql')) {
    echo "<div class='test-item success'>
            ✅ <strong>PDO MySQL Extension</strong> is loaded
          </div>";
} else {
    echo "<div class='test-item error'>
            ❌ <strong>PDO MySQL Extension</strong> is NOT loaded
          </div>";
}

if (extension_loaded('mysqli')) {
    echo "<div class='test-item success'>
            ✅ <strong>MySQLi Extension</strong> is loaded
          </div>";
} else {
    echo "<div class='test-item error'>
            ❌ <strong>MySQLi Extension</strong> is NOT loaded
          </div>";
}

// Test 2: Try different connection methods
echo "<h2 style='margin-top: 30px; margin-bottom: 15px;'>Test 2: Connection Attempts</h2>";

$host = "localhost";
$username = "root";
$password = "";
$dbname = "uc_intramurals";

// Test 2a: PDO with localhost
echo "<div class='test-item info'><strong>Attempting PDO connection with 'localhost'...</strong></div>";
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='test-item success'>
            ✅ <strong>PDO Connection SUCCESS</strong> with 'localhost'
          </div>";
    $conn = null;
} catch(PDOException $e) {
    echo "<div class='test-item error'>
            ❌ <strong>PDO Connection FAILED</strong> with 'localhost'<br>
            Error: " . htmlspecialchars($e->getMessage()) . "
          </div>";
}

// Test 2b: PDO with 127.0.0.1
echo "<div class='test-item info'><strong>Attempting PDO connection with '127.0.0.1'...</strong></div>";
try {
    $conn = new PDO("mysql:host=127.0.0.1;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='test-item success'>
            ✅ <strong>PDO Connection SUCCESS</strong> with '127.0.0.1'
          </div>";
    $conn = null;
} catch(PDOException $e) {
    echo "<div class='test-item error'>
            ❌ <strong>PDO Connection FAILED</strong> with '127.0.0.1'<br>
            Error: " . htmlspecialchars($e->getMessage()) . "
          </div>";
}

// Test 2c: PDO with socket (Mac specific)
$socket = "/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock";
if (file_exists($socket)) {
    echo "<div class='test-item success'>
            ✅ <strong>MySQL Socket File EXISTS</strong> at: <code>$socket</code>
          </div>";
    
    echo "<div class='test-item info'><strong>Attempting PDO connection with socket...</strong></div>";
    try {
        $conn = new PDO("mysql:unix_socket=$socket;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<div class='test-item success'>
                ✅ <strong>PDO Connection SUCCESS</strong> with socket
              </div>";
        $conn = null;
    } catch(PDOException $e) {
        echo "<div class='test-item error'>
                ❌ <strong>PDO Connection FAILED</strong> with socket<br>
                Error: " . htmlspecialchars($e->getMessage()) . "
              </div>";
    }
} else {
    echo "<div class='test-item warning'>
            ⚠️ <strong>MySQL Socket File NOT FOUND</strong> at: <code>$socket</code><br>
            This might mean MySQL is not running or socket is in different location.
          </div>";
}

// Test 3: Check if MySQL port is accessible
echo "<h2 style='margin-top: 30px; margin-bottom: 15px;'>Test 3: Port Accessibility</h2>";

$port = 3306;
$connection = @fsockopen('localhost', $port, $errno, $errstr, 2);
if ($connection) {
    echo "<div class='test-item success'>
            ✅ <strong>Port 3306 is OPEN</strong> - MySQL service is likely running
          </div>";
    fclose($connection);
} else {
    echo "<div class='test-item error'>
            ❌ <strong>Port 3306 is CLOSED</strong> - MySQL service is likely NOT running<br>
            Error: $errstr ($errno)<br><br>
            <strong>SOLUTION:</strong> Go to XAMPP Control Panel and click 'Start' for MySQL
          </div>";
}

// Test 4: Check database existence
echo "<h2 style='margin-top: 30px; margin-bottom: 15px;'>Test 4: Database Check</h2>";

try {
    $conn = new PDO("mysql:host=127.0.0.1", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $conn->query("SHOW DATABASES LIKE '$dbname'");
    if ($stmt->rowCount() > 0) {
        echo "<div class='test-item success'>
                ✅ <strong>Database '$dbname' EXISTS</strong>
              </div>";
    } else {
        echo "<div class='test-item warning'>
                ⚠️ <strong>Database '$dbname' DOES NOT EXIST</strong><br>
                You need to create it in phpMyAdmin or import database.sql
              </div>";
    }
    $conn = null;
} catch(PDOException $e) {
    echo "<div class='test-item error'>
            ❌ <strong>Cannot check database</strong> - Connection failed<br>
            Error: " . htmlspecialchars($e->getMessage()) . "
          </div>";
}

// Summary
echo "<h2 style='margin-top: 30px; margin-bottom: 15px;'>📋 Summary & Recommendations</h2>";

echo "<div class='test-item info'>
        <strong>What to do next:</strong><br><br>
        1. <strong>If port 3306 is closed:</strong> Start MySQL in XAMPP Control Panel<br>
        2. <strong>If socket file not found:</strong> MySQL might not be running or configured incorrectly<br>
        3. <strong>If connection works with 127.0.0.1 but not localhost:</strong> Update config.php to use '127.0.0.1'<br>
        4. <strong>If database doesn't exist:</strong> Create it in phpMyAdmin or import database.sql<br>
        5. <strong>Read the full guide:</strong> Check FIX_MYSQL_CONNECTION.md for detailed solutions
      </div>";

echo "<div style='text-align: center; margin-top: 30px;'>
        <a href='login.php' style='display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>
      </div>";

echo "    </div>
</body>
</html>";
?>

