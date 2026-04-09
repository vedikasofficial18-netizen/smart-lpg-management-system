<?php
// Booking management PHP file
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Request new booking
function requestBooking($userId) {
    global $db;
    
    try {
        // Check if user has pending booking
        $checkQuery = "SELECT booking_id FROM bookings 
                      WHERE user_id = :user_id AND status = 'pending' LIMIT 1";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':user_id', $userId);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            return [
                'success' => false,
                'message' => 'You already have a pending booking request!'
            ];
        }
        
        // Create new booking
        $query = "INSERT INTO bookings (user_id, status, booking_date, notes) 
                  VALUES (:user_id, 'pending', CURDATE(), 'User requested new cylinder')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        
        if ($stmt->execute()) {
            $bookingId = $db->lastInsertId();
            
            // Create notification for user
            createNotification($userId, 'Booking Requested', 
                'Your booking request has been submitted and is pending approval.', 'info');
            
            // Create notification for admin
            $adminQuery = "SELECT id FROM users WHERE role = 'admin'";
            $adminStmt = $db->prepare($adminQuery);
            $adminStmt->execute();
            $admins = $adminStmt->fetchAll(PDO::FETCH_COLUMN);
            
            foreach ($admins as $adminId) {
                createNotification($adminId, 'New Booking Request', 
                    "New booking request received from user ID: $userId", 'info');
            }
            
            return [
                'success' => true,
                'message' => 'Booking request submitted successfully!',
                'booking_id' => $bookingId
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to submit booking request!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Update booking status (admin only)
function updateBookingStatus($bookingId, $status, $adminNotes = '') {
    global $db;
    
    try {
        // Get booking details
        $getBookingQuery = "SELECT b.*, u.name as user_name, u.email as user_email 
                           FROM bookings b 
                           JOIN users u ON b.user_id = u.id 
                           WHERE b.booking_id = :booking_id";
        $getBookingStmt = $db->prepare($getBookingQuery);
        $getBookingStmt->bindParam(':booking_id', $bookingId);
        $getBookingStmt->execute();
        $booking = $getBookingStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$booking) {
            return [
                'success' => false,
                'message' => 'Booking not found!'
            ];
        }
        
        // Update booking status
        $query = "UPDATE bookings 
                  SET status = :status, admin_notes = :admin_notes, updated_at = CURRENT_TIMESTAMP";
        
        // Set delivery date if approved
        if ($status === 'approved') {
            $deliveryDate = date('Y-m-d', strtotime('+2 days'));
            $query .= ", delivery_date = :delivery_date";
        }
        
        $query .= " WHERE booking_id = :booking_id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':admin_notes', $adminNotes);
        $stmt->bindParam(':booking_id', $bookingId);
        
        if ($status === 'approved') {
            $stmt->bindParam(':delivery_date', $deliveryDate);
        }
        
        if ($stmt->execute()) {
            // Create notification for user
            $message = "Your booking #$bookingId has been " . ucfirst($status);
            if ($status === 'approved') {
                $message .= ". Delivery scheduled for " . date('M d, Y', strtotime($deliveryDate));
                $notificationType = 'success';
            } elseif ($status === 'rejected') {
                $message .= ". Reason: " . $adminNotes;
                $notificationType = 'danger';
            } else {
                $notificationType = 'info';
            }
            
            createNotification($booking['user_id'], 'Booking Status Updated', $message, $notificationType);
            
            return [
                'success' => true,
                'message' => "Booking status updated to $status successfully!"
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to update booking status!'
            ];
        }
    } catch(PDOException $exception) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $exception->getMessage()
        ];
    }
}

// Get user bookings
function getUserBookings($userId, $limit = 10) {
    global $db;
    
    try {
        $query = "SELECT booking_id, status, booking_date, delivery_date, notes, admin_notes, created_at 
                  FROM bookings 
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

// Get all bookings (admin only)
function getAllBookings($status = 'all', $limit = 50) {
    global $db;
    
    try {
        $query = "SELECT b.booking_id, b.status, b.booking_date, b.delivery_date, b.notes, b.admin_notes, b.created_at,
                        u.name as user_name, u.email as user_email, u.connection_id, u.phone
                  FROM bookings b 
                  JOIN users u ON b.user_id = u.id";
        
        if ($status !== 'all') {
            $query .= " WHERE b.status = :status";
        }
        
        $query .= " ORDER BY b.created_at DESC LIMIT :limit";
        
        $stmt = $db->prepare($query);
        
        if ($status !== 'all') {
            $stmt->bindParam(':status', $status);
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

// Get booking statistics (admin only)
function getBookingStats() {
    global $db;
    
    try {
        $query = "SELECT 
                    COUNT(*) as total_bookings,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_bookings,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_bookings,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_bookings,
                    SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_bookings,
                    COUNT(DISTINCT user_id) as unique_users
                  FROM bookings 
                  WHERE booking_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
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

// Get monthly booking data for charts
function getMonthlyBookingData($months = 6) {
    global $db;
    
    try {
        $query = "SELECT 
                    DATE_FORMAT(booking_date, '%Y-%m') as month,
                    COUNT(*) as total_bookings,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                    SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered
                  FROM bookings 
                  WHERE booking_date >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
                  GROUP BY DATE_FORMAT(booking_date, '%Y-%m')
                  ORDER BY month";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':months', $months, PDO::PARAM_INT);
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

// createNotification function is already included from config/auth.php

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $response = ['success' => false, 'message' => 'Invalid request'];
    
    switch ($_POST['action']) {
        case 'request_booking':
            requireLogin();
            $userId = $_SESSION['user_id'];
            $response = requestBooking($userId);
            break;
            
        case 'update_status':
            requireAdmin();
            $bookingId = $_POST['booking_id'] ?? 0;
            $status = $_POST['status'] ?? 'pending';
            $adminNotes = $_POST['admin_notes'] ?? '';
            $response = updateBookingStatus($bookingId, $status, $adminNotes);
            break;
            
        case 'get_user_bookings':
            requireLogin();
            $userId = $_SESSION['user_id'];
            $limit = $_POST['limit'] ?? 10;
            $response = getUserBookings($userId, $limit);
            break;
            
        case 'get_all_bookings':
            requireAdmin();
            $status = $_POST['status'] ?? 'all';
            $limit = $_POST['limit'] ?? 50;
            $response = getAllBookings($status, $limit);
            break;
            
        case 'get_booking_stats':
            requireAdmin();
            $response = getBookingStats();
            break;
            
        case 'get_monthly_bookings':
            requireAdmin();
            $months = $_POST['months'] ?? 6;
            $response = getMonthlyBookingData($months);
            break;
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
?>
