<?php
// Simple test for authentication includes
echo "<h2>Testing Authentication System</h2>";

// Test 1: Include config/auth.php
echo "<h3>Test 1: Including config/auth.php</h3>";
try {
    require_once __DIR__ . '/config/auth.php';
    echo "✅ config/auth.php loaded successfully<br>";
} catch (Error $e) {
    echo "❌ Error in config/auth.php: " . $e->getMessage() . "<br>";
}

// Test 2: Include php/auth.php
echo "<h3>Test 2: Including php/auth.php</h3>";
try {
    require_once __DIR__ . '/php/auth.php';
    echo "✅ php/auth.php loaded successfully<br>";
} catch (Error $e) {
    echo "❌ Error in php/auth.php: " . $e->getMessage() . "<br>";
}

// Test 3: Test functions
echo "<h3>Test 3: Testing Functions</h3>";
try {
    if (function_exists('isLoggedIn')) {
        echo "✅ isLoggedIn() function exists<br>";
    } else {
        echo "❌ isLoggedIn() function missing<br>";
    }
    
    if (function_exists('login')) {
        echo "✅ login() function exists<br>";
    } else {
        echo "❌ login() function missing<br>";
    }
} catch (Exception $e) {
    echo "❌ Function test error: " . $e->getMessage() . "<br>";
}

echo "<h3>Test Complete!</h3>";
echo "<p><a href='index.php'>Go to Login Page</a></p>";
?>
