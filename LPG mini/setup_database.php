<?php
// Database Setup Script
echo "<h2>🗄️ Database Setup for Smart LPG Management</h2>";

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "lpg_management";

echo "<h3>Step 1: Testing MySQL Connection</h3>";

try {
    // Connect without database first
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ MySQL connection successful!<br>";
} catch(PDOException $e) {
    die("❌ MySQL connection failed: " . $e->getMessage() . "<br>
           <strong>Solution:</strong> Check if XAMPP MySQL is running.<br>
           <strong>Default XAMPP:</strong> Host=localhost, Username=root, Password=blank");
}

echo "<h3>Step 2: Creating Database</h3>";

try {
    // Create database if not exists
    $sql = "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8 COLLATE utf8_unicode_ci";
    $conn->exec($sql);
    echo "✅ Database '$database' created or already exists!<br>";
} catch(PDOException $e) {
    echo "❌ Database creation failed: " . $e->getMessage() . "<br>";
}

echo "<h3>Step 3: Connecting to Database</h3>";

try {
    // Connect to the specific database
    $conn = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connected to database '$database'!<br>";
} catch(PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}

echo "<h3>Step 4: Creating Tables</h3>";

try {
    // Check if tables exist first
    $stmt = $conn->query("SHOW TABLES");
    $existing_tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($existing_tables) > 0) {
        echo "ℹ️ Tables already exist. Skipping table creation.<br>";
        echo "📋 Existing tables: " . implode(', ', $existing_tables) . "<br>";
    } else {
        // Read and execute the SQL file
        $sql_file = __DIR__ . '/database_setup.sql';
        if (file_exists($sql_file)) {
            $sql = file_get_contents($sql_file);
            
            // Split SQL statements
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            
            $conn->beginTransaction();
            
            foreach ($statements as $statement) {
                if (!empty($statement) && 
                    !preg_match('/^--/', $statement) && 
                    !preg_match('/^CREATE DATABASE/', $statement) && 
                    !preg_match('/^USE/', $statement)) {
                    $conn->exec($statement);
                }
            }
            
            $conn->commit();
            echo "✅ All tables created successfully!<br>";
        } else {
            echo "❌ SQL file not found: $sql_file<br>";
        }
    }
} catch(PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo "❌ Table creation failed: " . $e->getMessage() . "<br>";
    echo "<strong>Solution:</strong> Check if tables already exist or if there's SQL syntax error.<br>";
}

echo "<h3>Step 5: Verification</h3>";

try {
    // Check if tables exist
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "📋 Tables in database '$database':<br>";
    foreach ($tables as $table) {
        echo "- $table<br>";
    }
    
    if (count($tables) > 0) {
        echo "<br>✅ Database setup completed successfully!<br>";
        echo "<p><strong>🚀 Next Step:</strong> <a href='index.php'>Go to Login Page</a></p>";
    } else {
        echo "<br>❌ No tables found. Please check SQL file.<br>";
    }
    
} catch(PDOException $e) {
    echo "❌ Verification failed: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>🔧 Manual Setup Instructions:</h3>";
echo "<ol>";
echo "<li>Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>";
echo "<li>Click on 'New' in left sidebar</li>";
echo "<li>Enter database name: <strong>lpg_management</strong></li>";
echo "<li>Click 'Create'</li>";
echo "<li>Select the database</li>";
echo "<li>Click 'Import' tab</li>";
echo "<li>Choose file: <strong>database_setup.sql</strong></li>";
echo "<li>Click 'Go'</li>";
echo "</ol>";

echo "<p><strong>⚡ Quick Fix:</strong> <a href='setup_database.php'>Run This Script Again</a></p>";
?>
