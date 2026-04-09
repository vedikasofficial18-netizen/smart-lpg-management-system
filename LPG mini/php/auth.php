<?php
// Authentication PHP file
require_once __DIR__ . '/../config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Login function
function login($email, $password) {
    global $db;
    
    try {
        // Prepare query to get user by email
        $query = "SELECT id, name, email, password, role, connection_id FROM users WHERE email = :email LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['connection_id'] = $user['connection_id'];
                
                // Update last login time
                $updateQuery = "UPDATE users SET updated_at = CURRENT_TIMESTAMP WHERE id = :id";
                $updateStmt = $db->prepare($updateQuery);
                $updateStmt->bindParam(':id', $user['id']);
                $updateStmt->execute();
                
                return [
                    'success' => true,
                    'role' => $user['role'],
                    'message' => 'Login successful!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Invalid password!'
                ];
            }
        } else {
            return [
                'success' => false,
                'message' => 'User not found!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Register new user
function register($name, $email, $password, $phone, $address) {
    global $db;
    
    try {
        // Check if email already exists
        $checkQuery = "SELECT id FROM users WHERE email = :email LIMIT 1";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            return [
                'success' => false,
                'message' => 'Email already exists!'
            ];
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Generate unique connection ID
        $connectionId = generateConnectionId();
        
        // Insert new user
        $query = "INSERT INTO users (name, email, password, role, connection_id, phone, address) 
                  VALUES (:name, :email, :password, 'user', :connection_id, :phone, :address)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':connection_id', $connectionId);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        
        if ($stmt->execute()) {
            $userId = $db->lastInsertId();
            
            // Create default gas usage record
            $usageQuery = "INSERT INTO gas_usage (user_id, last_refill_date, estimated_days, family_members, daily_usage) 
                          VALUES (:user_id, CURDATE(), 30, 1, 0.50)";
            $usageStmt = $db->prepare($usageQuery);
            $usageStmt->bindParam(':user_id', $userId);
            $usageStmt->execute();
            
            return [
                'success' => true,
                'message' => 'Registration successful! You can now login.',
                'connection_id' => $connectionId
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Registration failed!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Generate unique connection ID
function generateConnectionId() {
    global $db;
    
    do {
        $randomNum = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
        $connectionId = 'LPG' . $randomNum;
        
        // Check if connection ID already exists
        $checkQuery = "SELECT id FROM users WHERE connection_id = :connection_id LIMIT 1";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':connection_id', $connectionId);
        $checkStmt->execute();
        
    } while ($checkStmt->rowCount() > 0);
    
    return $connectionId;
}

// Get user profile
function getUserProfile($userId) {
    global $db;
    
    try {
        $query = "SELECT u.id, u.name, u.email, u.connection_id, u.phone, u.address, 
                        gu.last_refill_date, gu.estimated_days, gu.remaining_days, 
                        gu.family_members, gu.daily_usage
                  FROM users u
                  LEFT JOIN gas_usage gu ON u.id = gu.user_id
                  WHERE u.id = :id LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return [
                'success' => true,
                'data' => $stmt->fetch(PDO::FETCH_ASSOC)
            ];
        } else {
            return [
                'success' => false,
                'message' => 'User not found!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Update user profile
function updateProfile($userId, $name, $phone, $address) {
    global $db;
    
    try {
        $query = "UPDATE users SET name = :name, phone = :phone, address = :address, updated_at = CURRENT_TIMESTAMP 
                  WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':id', $userId);
        
        if ($stmt->execute()) {
            return [
                'success' => true,
                'message' => 'Profile updated successfully!'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Profile update failed!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Update gas usage
function updateGasUsage($userId, $lastRefillDate, $estimatedDays, $familyMembers, $dailyUsage) {
    global $db;
    
    try {
        // Calculate remaining days
        $today = new DateTime();
        $refillDate = new DateTime($lastRefillDate);
        $daysSinceRefill = $today->diff($refillDate)->days;
        $remainingDays = $estimatedDays - $daysSinceRefill;
        
        $query = "UPDATE gas_usage 
                  SET last_refill_date = :last_refill_date, estimated_days = :estimated_days, 
                      family_members = :family_members, daily_usage = :daily_usage, 
                      remaining_days = :remaining_days, updated_at = CURRENT_TIMESTAMP
                  WHERE user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':last_refill_date', $lastRefillDate);
        $stmt->bindParam(':estimated_days', $estimatedDays);
        $stmt->bindParam(':family_members', $familyMembers);
        $stmt->bindParam(':daily_usage', $dailyUsage);
        $stmt->bindParam(':remaining_days', $remainingDays);
        $stmt->bindParam(':user_id', $userId);
        
        if ($stmt->execute()) {
            // Check if gas is low and create notification
            if ($remainingDays <= 7) {
                createNotification($userId, 'Gas Low Alert', 
                    "Your LPG cylinder will run out in $remainingDays days. Please book a refill.", 
                    $remainingDays <= 3 ? 'danger' : 'warning');
            }
            
            return [
                'success' => true,
                'message' => 'Gas usage updated successfully!',
                'remaining_days' => $remainingDays
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Gas usage update failed!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// createNotification function is already included from config/auth.php

// Get user notifications
function getNotifications($userId, $limit = 10) {
    global $db;
    
    try {
        $query = "SELECT id, title, message, type, is_read, created_at 
                  FROM notifications 
                  WHERE user_id = :user_id 
                  ORDER BY created_at DESC 
                  LIMIT :limit";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return [
            'success' => true,
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ];
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Mark notification as read
function markNotificationAsRead($notificationId) {
    global $db;
    
    try {
        $query = "UPDATE notifications SET is_read = TRUE WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $notificationId);
        $stmt->execute();
        
        return true;
    } catch(PDOException $exception) {
        return false;
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $response = ['success' => false, 'message' => 'Invalid request'];
    
    switch ($_POST['action']) {
        case 'login':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $response = login($email, $password);
            break;
            
        case 'register':
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            $response = register($name, $email, $password, $phone, $address);
            break;
            
        case 'update_profile':
            requireLogin();
            $userId = $_SESSION['user_id'];
            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            $response = updateProfile($userId, $name, $phone, $address);
            break;
            
        case 'update_gas_usage':
            requireLogin();
            $userId = $_SESSION['user_id'];
            $lastRefillDate = $_POST['last_refill_date'] ?? '';
            $estimatedDays = $_POST['estimated_days'] ?? 30;
            $familyMembers = $_POST['family_members'] ?? 1;
            $dailyUsage = $_POST['daily_usage'] ?? 0.50;
            $response = updateGasUsage($userId, $lastRefillDate, $estimatedDays, $familyMembers, $dailyUsage);
            break;
            
        case 'mark_notification_read':
            requireLogin();
            $notificationId = $_POST['notification_id'] ?? 0;
            if (markNotificationAsRead($notificationId)) {
                $response = ['success' => true, 'message' => 'Notification marked as read'];
            }
            break;
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
?>
