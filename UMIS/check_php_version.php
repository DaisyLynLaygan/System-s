<?php
// ============================================
// PHP VERSION CHECKER
// ============================================
// Run this file to check if your PHP version is compatible
// Go to: http://localhost/UMIS/check_php_version.php

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>PHP Version Check - UC Intramurals</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 600px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .check-item {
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
        
        .warning {
            background: #fff3cd;
            border-left-color: #ffc107;
            color: #856404;
        }
        
        .info {
            background: #d1ecf1;
            border-left-color: #17a2b8;
            color: #0c5460;
        }
        
        .version {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            text-align: center;
            width: 100%;
            text-align: center;
        }
        
        .btn:hover {
            background: #5568d3;
        }
        
        .center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 PHP Compatibility Check</h1>";

// Get PHP version
$phpVersion = phpversion();
$phpVersionFloat = floatval($phpVersion);

echo "<div class='version'>PHP Version: " . $phpVersion . "</div>";

// Check minimum required version (PHP 5.5.0)
$minVersion = 5.5;
$isCompatible = ($phpVersionFloat >= $minVersion);

if ($isCompatible) {
    echo "<div class='check-item success'>
            ✅ <strong>PHP Version is Compatible!</strong><br>
            Your PHP version ($phpVersion) meets the minimum requirement (PHP 5.5+)
          </div>";
} else {
    echo "<div class='check-item error'>
            ❌ <strong>PHP Version is Too Old!</strong><br>
            Your PHP version ($phpVersion) is below the minimum requirement (PHP 5.5+)<br>
            Please update XAMPP to a newer version.
          </div>";
}

// Check for required PHP extensions
$requiredExtensions = ['pdo', 'pdo_mysql', 'session', 'mbstring'];

echo "<h2 style='margin-top: 30px; margin-bottom: 15px;'>Required Extensions:</h2>";

foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<div class='check-item success'>
                ✅ <strong>$ext</strong> - Installed and enabled
              </div>";
    } else {
        echo "<div class='check-item error'>
                ❌ <strong>$ext</strong> - NOT FOUND! This extension is required.
              </div>";
    }
}

// Check for password_hash function (PHP 5.5+)
if (function_exists('password_hash')) {
    echo "<div class='check-item success'>
            ✅ <strong>password_hash()</strong> function is available
          </div>";
} else {
    echo "<div class='check-item error'>
            ❌ <strong>password_hash()</strong> function is NOT available (requires PHP 5.5+)
          </div>";
}

// Check for password_verify function (PHP 5.5+)
if (function_exists('password_verify')) {
    echo "<div class='check-item success'>
            ✅ <strong>password_verify()</strong> function is available
          </div>";
} else {
    echo "<div class='check-item error'>
            ❌ <strong>password_verify()</strong> function is NOT available (requires PHP 5.5+)
          </div>";
}

// Check PDO MySQL
if (extension_loaded('pdo') && extension_loaded('pdo_mysql')) {
    echo "<div class='check-item success'>
            ✅ <strong>PDO MySQL</strong> is available for database connections
          </div>";
} else {
    echo "<div class='check-item error'>
            ❌ <strong>PDO MySQL</strong> is NOT available. Database connections will fail!
          </div>";
}

// Overall status
$allGood = $isCompatible && 
           extension_loaded('pdo') && 
           extension_loaded('pdo_mysql') && 
           extension_loaded('session') &&
           function_exists('password_hash') &&
           function_exists('password_verify');

if ($allGood) {
    echo "<div class='check-item success' style='margin-top: 30px; font-size: 18px;'>
            🎉 <strong>All Checks Passed!</strong><br>
            Your PHP environment is fully compatible with this system.
          </div>";
} else {
    echo "<div class='check-item error' style='margin-top: 30px; font-size: 18px;'>
            ⚠️ <strong>Some Issues Found</strong><br>
            Please fix the issues above before using the system.
          </div>";
}

echo "<div class='center'>
        <a href='login.php' class='btn'>Go to Login Page</a>
      </div>
    </div>
</body>
</html>";
?>

