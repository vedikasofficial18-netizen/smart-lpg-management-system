<?php
// Test the function redeclaration fix
echo "<h2>🧪 Testing Function Redclaration Fix</h2>";

// Include all files like the main application
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/booking.php';

echo "<h3>✅ All files included successfully!</h3>";

// Test if createNotification function exists
if (function_exists('createNotification')) {
    echo "✅ createNotification() function exists (no redeclaration)<br>";
} else {
    echo "❌ createNotification() function missing<br>";
}

// Test other key functions
$functions_to_test = [
    'login', 'register', 'getUserProfile', 'requestBooking', 
    'updateBookingStatus', 'getAllUsers', 'getBookingStats'
];

echo "<h3>🔍 Testing Key Functions:</h3>";
foreach ($functions_to_test as $func) {
    if (function_exists($func)) {
        echo "✅ $func() - OK<br>";
    } else {
        echo "❌ $func() - Missing<br>";
    }
}

echo "<h3>🎉 Fix Complete!</h3>";
echo "<p>The function redeclaration error should now be resolved.</p>";
echo "<p><strong>Next Step:</strong> <a href='index.php'>Go to Login Page</a></p>";
?>
