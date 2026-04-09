<?php
// Debug file to test includes
echo "<h2>Testing File Paths</h2>";

echo "<h3>Current Directory:</h3>";
echo __DIR__ . "<br>";

echo "<h3>Checking if files exist:</h3>";

// Check database.php
$db_path = __DIR__ . '/config/database.php';
echo "Database file: " . $db_path . "<br>";
echo "Exists: " . (file_exists($db_path) ? "✅ YES" : "❌ NO") . "<br><br>";

// Check auth.php
$auth_path = __DIR__ . '/config/auth.php';
echo "Auth file: " . $auth_path . "<br>";
echo "Exists: " . (file_exists($auth_path) ? "✅ YES" : "❌ NO") . "<br><br>";

// List files in config directory
echo "<h3>Files in config directory:</h3>";
$config_files = scandir(__DIR__ . '/config');
foreach ($config_files as $file) {
    if ($file !== '.' && $file !== '..') {
        echo "- " . $file . "<br>";
    }
}

echo "<h3>Testing include:</h3>";
try {
    require_once __DIR__ . '/config/database.php';
    echo "✅ Database.php included successfully<br>";
} catch (Exception $e) {
    echo "❌ Database.php error: " . $e->getMessage() . "<br>";
}

try {
    require_once __DIR__ . '/config/auth.php';
    echo "✅ Auth.php included successfully<br>";
} catch (Exception $e) {
    echo "❌ Auth.php error: " . $e->getMessage() . "<br>";
}
?>
