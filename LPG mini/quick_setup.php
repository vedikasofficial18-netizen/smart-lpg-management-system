<?php
// Quick Database Setup - No Transactions
echo "<h2>🚀 Quick Database Setup</h2>";

$host = "localhost";
$username = "root";
$password = "";
$database = "lpg_management";

try {
    // Connect to MySQL
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ MySQL connected<br>";
    
    // Create database
    $conn->exec("CREATE DATABASE IF NOT EXISTS `$database`");
    echo "✅ Database created<br>";
    
    // Select database
    $conn->exec("USE `$database`");
    echo "✅ Database selected<br>";
    
    // Create tables one by one
    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
            connection_id VARCHAR(50) UNIQUE,
            phone VARCHAR(20),
            address TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS gas_usage (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            last_refill_date DATE NOT NULL,
            estimated_days INT NOT NULL DEFAULT 30,
            family_members INT DEFAULT 1,
            daily_usage DECIMAL(4,2) DEFAULT 0.50,
            remaining_days INT,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )",
        
        "CREATE TABLE IF NOT EXISTS bookings (
            booking_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            status ENUM('pending', 'approved', 'rejected', 'delivered') DEFAULT 'pending',
            booking_date DATE NOT NULL,
            delivery_date DATE,
            notes TEXT,
            admin_notes TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )",
        
        "CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            type ENUM('info', 'warning', 'success', 'danger') DEFAULT 'info',
            is_read BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )"
    ];
    
    foreach ($tables as $sql) {
        try {
            $conn->exec($sql);
        } catch(PDOException $e) {
            echo "⚠️ Table creation note: " . $e->getMessage() . "<br>";
        }
    }
    
    // Insert admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->exec("INSERT IGNORE INTO users (name, email, password, role, connection_id) 
                  VALUES ('Admin User', 'admin@lpg.com', '$admin_password', 'admin', 'ADMIN001')");
    
    // Insert sample users
    $user_password = password_hash('password', PASSWORD_DEFAULT);
    $conn->exec("INSERT IGNORE INTO users (name, email, password, role, connection_id, phone, address) 
                  VALUES 
                  ('John Doe', 'john@example.com', '$user_password', 'user', 'LPG001', '9876543210', '123 Main St, City'),
                  ('Jane Smith', 'jane@example.com', '$user_password', 'user', 'LPG002', '9876543211', '456 Oak Ave, Town')");
    
    echo "✅ Tables and sample data created successfully!<br>";
    
    // Verify
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>📋 Created Tables:</h3>";
    foreach ($tables as $table) {
        echo "✅ $table<br>";
    }
    
    echo "<h3>🎉 Setup Complete!</h3>";
    echo "<p><strong>Next Step:</strong> <a href='index.php'>Go to Login Page</a></p>";
    echo "<p><strong>Login:</strong> admin@lpg.com / admin123</p>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "<strong>Solution:</strong> Make sure XAMPP MySQL is running.<br>";
}
?>
