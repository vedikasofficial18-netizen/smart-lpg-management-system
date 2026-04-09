-- Smart LPG Management System Database Schema
-- Create database first: CREATE DATABASE lpg_management;
-- USE lpg_management;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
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
);

-- Create gas_usage table
CREATE TABLE IF NOT EXISTS gas_usage (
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
);

-- Create bookings table
CREATE TABLE IF NOT EXISTS bookings (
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
);

-- Create notifications table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'warning', 'success', 'danger') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role, connection_id) VALUES 
('Admin User', 'admin@lpg.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'ADMIN001');

-- Insert sample users for testing
INSERT INTO users (name, email, password, role, connection_id, phone, address) VALUES 
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'LPG001', '9876543210', '123 Main St, City'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'LPG002', '9876543211', '456 Oak Ave, Town');

-- Insert sample gas usage data
INSERT INTO gas_usage (user_id, last_refill_date, estimated_days, family_members, daily_usage, remaining_days) VALUES 
(2, '2024-01-15', 30, 4, 0.50, 10),
(3, '2024-01-20', 25, 3, 0.45, 15);

-- Insert sample bookings
INSERT INTO bookings (user_id, status, booking_date, delivery_date, notes) VALUES 
(2, 'pending', '2024-02-01', '2024-02-03', 'Regular refill'),
(3, 'approved', '2024-01-28', '2024-01-30', 'Emergency refill');

-- Insert sample notifications
INSERT INTO notifications (user_id, title, message, type) VALUES 
(2, 'Gas Low Alert', 'Your LPG cylinder will run out in 10 days. Please book a refill.', 'warning'),
(3, 'Booking Approved', 'Your booking request has been approved. Delivery scheduled for Jan 30, 2024.', 'success');

-- Create indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_gas_usage_user_id ON gas_usage(user_id);
CREATE INDEX idx_bookings_user_id ON bookings(user_id);
CREATE INDEX idx_bookings_status ON bookings(status);
CREATE INDEX idx_notifications_user_id ON notifications(user_id);
CREATE INDEX idx_notifications_is_read ON notifications(is_read);

-- Create view for user dashboard statistics
CREATE VIEW user_stats AS
SELECT 
    u.id,
    u.name,
    u.email,
    u.connection_id,
    gu.last_refill_date,
    gu.estimated_days,
    gu.remaining_days,
    gu.family_members,
    gu.daily_usage,
    COUNT(b.booking_id) as total_bookings,
    SUM(CASE WHEN b.status = 'pending' THEN 1 ELSE 0 END) as pending_bookings,
    SUM(CASE WHEN b.status = 'approved' THEN 1 ELSE 0 END) as approved_bookings
FROM users u
LEFT JOIN gas_usage gu ON u.id = gu.user_id
LEFT JOIN bookings b ON u.id = b.user_id
GROUP BY u.id, u.name, u.email, u.connection_id, gu.last_refill_date, gu.estimated_days, gu.remaining_days, gu.family_members, gu.daily_usage;

-- Create view for admin dashboard statistics
CREATE VIEW admin_stats AS
SELECT 
    COUNT(DISTINCT u.id) as total_users,
    COUNT(DISTINCT CASE WHEN u.role = 'user' THEN u.id END) as total_regular_users,
    COUNT(DISTINCT CASE WHEN u.role = 'admin' THEN u.id END) as total_admins,
    COUNT(b.booking_id) as total_bookings,
    SUM(CASE WHEN b.status = 'pending' THEN 1 ELSE 0 END) as pending_bookings,
    SUM(CASE WHEN b.status = 'approved' THEN 1 ELSE 0 END) as approved_bookings,
    SUM(CASE WHEN b.status = 'rejected' THEN 1 ELSE 0 END) as rejected_bookings,
    SUM(CASE WHEN b.status = 'delivered' THEN 1 ELSE 0 END) as delivered_bookings,
    AVG(gu.estimated_days) as avg_cylinder_duration,
    SUM(gu.family_members) as total_family_members_served
FROM users u
LEFT JOIN bookings b ON u.id = b.user_id
LEFT JOIN gas_usage gu ON u.id = gu.user_id;

-- Create trigger to update remaining_days automatically
DELIMITER //
CREATE TRIGGER update_remaining_days_before_insert
BEFORE INSERT ON gas_usage
FOR EACH ROW
BEGIN
    IF NEW.last_refill_date IS NOT NULL AND NEW.estimated_days IS NOT NULL THEN
        SET NEW.remaining_days = NEW.estimated_days - DATEDIFF(CURDATE(), NEW.last_refill_date);
    END IF;
END//

CREATE TRIGGER update_remaining_days_before_update
BEFORE UPDATE ON gas_usage
FOR EACH ROW
BEGIN
    IF NEW.last_refill_date IS NOT NULL AND NEW.estimated_days IS NOT NULL THEN
        SET NEW.remaining_days = NEW.estimated_days - DATEDIFF(CURDATE(), NEW.last_refill_date);
    END IF;
END//
DELIMITER ;

-- Create stored procedure for user registration
DELIMITER //
CREATE PROCEDURE register_user(
    IN p_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_password VARCHAR(255),
    IN p_phone VARCHAR(20),
    IN p_address TEXT
)
BEGIN
    DECLARE v_connection_id VARCHAR(50);
    DECLARE v_user_id INT;
    
    -- Generate unique connection ID
    SET v_connection_id = CONCAT('LPG', LPAD((SELECT COALESCE(MAX(id), 0) + 1 FROM users), 3, '0'));
    
    -- Insert user
    INSERT INTO users (name, email, password, role, connection_id, phone, address)
    VALUES (p_name, p_email, p_password, 'user', v_connection_id, p_phone, p_address);
    
    -- Get the new user ID
    SET v_user_id = LAST_INSERT_ID();
    
    -- Create default gas usage record
    INSERT INTO gas_usage (user_id, last_refill_date, estimated_days, family_members, daily_usage)
    VALUES (v_user_id, CURDATE(), 30, 1, 0.50);
    
    SELECT v_user_id as user_id, v_connection_id as connection_id;
END//
DELIMITER ;

-- Create stored procedure for booking statistics
DELIMITER //
CREATE PROCEDURE get_booking_stats(IN months INT)
BEGIN
    SELECT 
        DATE_FORMAT(booking_date, '%Y-%m') as month,
        COUNT(*) as total_bookings,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
        SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered
    FROM bookings 
    WHERE booking_date >= DATE_SUB(CURDATE(), INTERVAL months MONTH)
    GROUP BY DATE_FORMAT(booking_date, '%Y-%m')
    ORDER BY month;
END//
DELIMITER ;

-- Create stored procedure for usage statistics
DELIMITER //
CREATE PROCEDURE get_usage_stats(IN months INT)
BEGIN
    SELECT 
        DATE_FORMAT(last_refill_date, '%Y-%m') as month,
        COUNT(*) as total_refills,
        AVG(estimated_days) as avg_duration,
        AVG(family_members) as avg_family_size,
        AVG(daily_usage) as avg_daily_usage
    FROM gas_usage 
    WHERE last_refill_date >= DATE_SUB(CURDATE(), INTERVAL months MONTH)
    GROUP BY DATE_FORMAT(last_refill_date, '%Y-%m')
    ORDER BY month;
END//
DELIMITER ;

-- Sample data for testing (more comprehensive)
INSERT INTO users (name, email, password, role, connection_id, phone, address) VALUES 
('Alice Johnson', 'alice@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'LPG003', '9876543212', '789 Pine Rd, Village'),
('Bob Wilson', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'LPG004', '9876543213', '321 Elm St, County'),
('Carol Davis', 'carol@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'LPG005', '9876543214', '654 Maple Dr, District');

-- More sample gas usage data
INSERT INTO gas_usage (user_id, last_refill_date, estimated_days, family_members, daily_usage, remaining_days) VALUES 
(4, '2024-01-10', 35, 5, 0.60, 5),
(5, '2024-01-25', 28, 2, 0.40, 20),
(6, '2024-01-18', 32, 4, 0.55, 12);

-- More sample bookings
INSERT INTO bookings (user_id, status, booking_date, delivery_date, notes) VALUES 
(4, 'delivered', '2024-01-05', '2024-01-07', 'Monthly refill'),
(5, 'rejected', '2024-01-22', NULL, 'Duplicate request'),
(6, 'approved', '2024-01-30', '2024-02-01', 'Scheduled delivery');

-- More sample notifications
INSERT INTO notifications (user_id, title, message, type) VALUES 
(4, 'Critical Alert', 'Your LPG cylinder will run out in 5 days! Immediate refill required.', 'danger'),
(5, 'Booking Rejected', 'Your recent booking request was rejected due to duplicate request.', 'danger'),
(6, 'Delivery Scheduled', 'Your approved booking has been scheduled for delivery on Feb 1, 2024.', 'success');
