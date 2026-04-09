<?php
// User management PHP file (Admin only)
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Get all users
function getAllUsers($role = 'all', $limit = 50) {
    global $db;
    
    try {
        $query = "SELECT id, name, email, role, connection_id, phone, address, created_at, updated_at
                  FROM users";
        
        if ($role !== 'all') {
            $query .= " WHERE role = :role";
        }
        
        $query .= " ORDER BY created_at DESC LIMIT :limit";
        
        $stmt = $db->prepare($query);
        
        if ($role !== 'all') {
            $stmt->bindParam(':role', $role);
        }
        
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

// Get user details with gas usage and booking info
function getUserDetails($userId) {
    global $db;
    
    try {
        $query = "SELECT u.id, u.name, u.email, u.role, u.connection_id, u.phone, u.address, u.created_at,
                        gu.last_refill_date, gu.estimated_days, gu.remaining_days, gu.family_members, gu.daily_usage,
                        COUNT(b.booking_id) as total_bookings,
                        SUM(CASE WHEN b.status = 'pending' THEN 1 ELSE 0 END) as pending_bookings,
                        SUM(CASE WHEN b.status = 'approved' THEN 1 ELSE 0 END) as approved_bookings
                  FROM users u
                  LEFT JOIN gas_usage gu ON u.id = gu.user_id
                  LEFT JOIN bookings b ON u.id = b.user_id
                  WHERE u.id = :id
                  GROUP BY u.id, u.name, u.email, u.role, u.connection_id, u.phone, u.address, u.created_at,
                           gu.last_refill_date, gu.estimated_days, gu.remaining_days, gu.family_members, gu.daily_usage";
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

// Add new user (admin only)
function addUser($name, $email, $password, $role, $phone, $address) {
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
        
        // Generate unique connection ID for regular users
        $connectionId = ($role === 'user') ? generateConnectionId() : null;
        
        // Insert new user
        $query = "INSERT INTO users (name, email, password, role, connection_id, phone, address) 
                  VALUES (:name, :email, :password, :role, :connection_id, :phone, :address)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':connection_id', $connectionId);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        
        if ($stmt->execute()) {
            $userId = $db->lastInsertId();
            
            // Create gas usage record for regular users
            if ($role === 'user') {
                $usageQuery = "INSERT INTO gas_usage (user_id, last_refill_date, estimated_days, family_members, daily_usage) 
                              VALUES (:user_id, CURDATE(), 30, 1, 0.50)";
                $usageStmt = $db->prepare($usageQuery);
                $usageStmt->bindParam(':user_id', $userId);
                $usageStmt->execute();
            }
            
            return [
                'success' => true,
                'message' => 'User added successfully!',
                'user_id' => $userId,
                'connection_id' => $connectionId
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to add user!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Update user (admin only)
function updateUser($userId, $name, $email, $role, $phone, $address) {
    global $db;
    
    try {
        // Check if email exists for another user
        $checkQuery = "SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->bindParam(':id', $userId);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            return [
                'success' => false,
                'message' => 'Email already exists for another user!'
            ];
        }
        
        // Get current user role
        $currentQuery = "SELECT role FROM users WHERE id = :id";
        $currentStmt = $db->prepare($currentQuery);
        $currentStmt->bindParam(':id', $userId);
        $currentStmt->execute();
        $currentUser = $currentStmt->fetch(PDO::FETCH_ASSOC);
        $currentRole = $currentUser['role'];
        
        // Update user
        $query = "UPDATE users SET name = :name, email = :email, role = :role, phone = :phone, 
                  address = :address, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':id', $userId);
        
        if ($stmt->execute()) {
            // Handle role change
            if ($currentRole !== $role) {
                if ($role === 'user' && $currentRole === 'admin') {
                    // Admin to user: create gas usage record and connection ID
                    $connectionId = generateConnectionId();
                    $updateConnectionQuery = "UPDATE users SET connection_id = :connection_id WHERE id = :id";
                    $updateConnectionStmt = $db->prepare($updateConnectionQuery);
                    $updateConnectionStmt->bindParam(':connection_id', $connectionId);
                    $updateConnectionStmt->bindParam(':id', $userId);
                    $updateConnectionStmt->execute();
                    
                    // Create gas usage record
                    $usageQuery = "INSERT INTO gas_usage (user_id, last_refill_date, estimated_days, family_members, daily_usage) 
                                  VALUES (:user_id, CURDATE(), 30, 1, 0.50)";
                    $usageStmt = $db->prepare($usageQuery);
                    $usageStmt->bindParam(':user_id', $userId);
                    $usageStmt->execute();
                } elseif ($role === 'admin' && $currentRole === 'user') {
                    // User to admin: remove connection ID
                    $updateConnectionQuery = "UPDATE users SET connection_id = NULL WHERE id = :id";
                    $updateConnectionStmt = $db->prepare($updateConnectionQuery);
                    $updateConnectionStmt->bindParam(':id', $userId);
                    $updateConnectionStmt->execute();
                }
            }
            
            return [
                'success' => true,
                'message' => 'User updated successfully!'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to update user!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Delete user (admin only)
function deleteUser($userId) {
    global $db;
    
    try {
        // Check if user exists
        $checkQuery = "SELECT role FROM users WHERE id = :id LIMIT 1";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':id', $userId);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() === 0) {
            return [
                'success' => false,
                'message' => 'User not found!'
            ];
        }
        
        $user = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        // Prevent deleting the last admin
        if ($user['role'] === 'admin') {
            $adminCountQuery = "SELECT COUNT(*) as count FROM users WHERE role = 'admin'";
            $adminCountStmt = $db->prepare($adminCountQuery);
            $adminCountStmt->execute();
            $adminCount = $adminCountStmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            if ($adminCount <= 1) {
                return [
                    'success' => false,
                    'message' => 'Cannot delete the last admin user!'
                ];
            }
        }
        
        // Delete user (cascading will handle related records)
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $userId);
        
        if ($stmt->execute()) {
            return [
                'success' => true,
                'message' => 'User deleted successfully!'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to delete user!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Get user statistics
function getUserStats() {
    global $db;
    
    try {
        $query = "SELECT 
                    COUNT(*) as total_users,
                    SUM(CASE WHEN role = 'user' THEN 1 ELSE 0 END) as total_regular_users,
                    SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as total_admins,
                    COUNT(CASE WHEN created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 1 END) as new_users_this_month,
                    COUNT(CASE WHEN updated_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) THEN 1 END) as active_users_this_week
                  FROM users";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        return [
            'success' => true,
            'data' => $stmt->fetch(PDO::FETCH_ASSOC)
        ];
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

// Reset user password (admin only)
function resetUserPassword($userId, $newPassword) {
    global $db;
    
    try {
        // Hash new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $query = "UPDATE users SET password = :password, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':id', $userId);
        
        if ($stmt->execute()) {
            return [
                'success' => true,
                'message' => 'Password reset successfully!'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to reset password!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $response = ['success' => false, 'message' => 'Invalid request'];
    
    switch ($_POST['action']) {
        case 'get_all_users':
            requireAdmin();
            $role = $_POST['role'] ?? 'all';
            $limit = $_POST['limit'] ?? 50;
            $response = getAllUsers($role, $limit);
            break;
            
        case 'get_user_details':
            requireAdmin();
            $userId = $_POST['user_id'] ?? 0;
            $response = getUserDetails($userId);
            break;
            
        case 'add_user':
            requireAdmin();
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'user';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            $response = addUser($name, $email, $password, $role, $phone, $address);
            break;
            
        case 'update_user':
            requireAdmin();
            $userId = $_POST['user_id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $role = $_POST['role'] ?? 'user';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            $response = updateUser($userId, $name, $email, $role, $phone, $address);
            break;
            
        case 'delete_user':
            requireAdmin();
            $userId = $_POST['user_id'] ?? 0;
            $response = deleteUser($userId);
            break;
            
        case 'get_user_stats':
            requireAdmin();
            $response = getUserStats();
            break;
            
        case 'reset_password':
            requireAdmin();
            $userId = $_POST['user_id'] ?? 0;
            $newPassword = $_POST['new_password'] ?? '';
            $response = resetUserPassword($userId, $newPassword);
            break;
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
?>
