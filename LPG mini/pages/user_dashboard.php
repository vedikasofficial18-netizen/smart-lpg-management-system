<?php
// User Dashboard
require_once __DIR__ . '/../config/auth.php';
requireLogin();

// Check if user is admin, redirect to admin dashboard
if (isAdmin()) {
    header("Location: admin_dashboard.php");
    exit();
}

// Get user information
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
$user_email = $_SESSION['email'];
$connection_id = $_SESSION['connection_id'];

// Get user profile and gas usage data
require_once '../php/auth.php';
$profileResult = getUserProfile($user_id);
$userData = $profileResult['success'] ? $profileResult['data'] : [];

// Get user bookings
require_once '../php/booking.php';
$bookingsResult = getUserBookings($user_id, 5);
$bookings = $bookingsResult['success'] ? $bookingsResult['data'] : [];

// Get notifications
$notificationsResult = getNotifications($user_id, 5);
$notifications = $notificationsResult['success'] ? $notificationsResult['data'] : [];

// Calculate gas status
$gasStatus = 'Unknown';
$gasStatusColor = '#b0b0b0';
$remainingDays = $userData['remaining_days'] ?? 0;

if ($remainingDays > 7) {
    $gasStatus = 'Good';
    $gasStatusColor = '#28a745';
} elseif ($remainingDays > 3) {
    $gasStatus = 'Low';
    $gasStatusColor = '#ffc107';
} elseif ($remainingDays > 0) {
    $gasStatus = 'Critical';
    $gasStatusColor = '#dc3545';
} else {
    $gasStatus = 'Empty';
    $gasStatusColor = '#dc3545';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Smart LPG Management System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='0.9em' font-size='90'>🔥</text></svg>">
    <style>
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .welcome-message {
            color: #4a9eff;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .header-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #4a9eff;
        }
        
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 0.5rem;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .quick-stat-card {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .quick-stat-card:hover {
            transform: translateY(-5px);
            border-color: #4a9eff;
        }
        
        .quick-stat-value {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .quick-stat-label {
            color: #b0b0b0;
            font-size: 0.9rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .calculator-form {
            display: grid;
            gap: 1rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .result-display {
            background: rgba(74, 158, 255, 0.1);
            border: 1px solid rgba(74, 158, 255, 0.3);
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1rem;
            text-align: center;
        }
        
        .result-display strong {
            color: #4a9eff;
            font-size: 1.2rem;
        }
        
        .cost-highlight {
            background: linear-gradient(45deg, rgba(255, 193, 7, 0.1), rgba(255, 152, 0, 0.1));
            border: 1px solid rgba(255, 193, 7, 0.3);
            padding: 1.5rem;
            border-radius: 15px;
            margin-top: 1rem;
            text-align: center;
        }
        
        .efficiency-excellent {
            border-left: 4px solid #28a745;
        }
        
        .efficiency-good {
            border-left: 4px solid #ffc107;
        }
        
        .efficiency-poor {
            border-left: 4px solid #dc3545;
        }
        
        .booking-card {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        
        .booking-btn {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }
        
        .booking-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.4);
        }
        
        .booking-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }
        
        .notification-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 0.5rem;
            border-left: 3px solid;
            transition: all 0.3s ease;
        }
        
        .notification-item:hover {
            background: rgba(255, 255, 255, 0.08);
        }
        
        .notification-item.info { border-left-color: #17a2b8; }
        .notification-item.warning { border-left-color: #ffc107; }
        .notification-item.success { border-left-color: #28a745; }
        .notification-item.danger { border-left-color: #dc3545; }
        
        .notification-title {
            font-weight: 600;
            margin-bottom: 0.3rem;
        }
        
        .notification-message {
            color: #b0b0b0;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }
        
        .notification-time {
            color: #666;
            font-size: 0.8rem;
        }
        
        .booking-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 3px solid #4a9eff;
        }
        
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .booking-id {
            font-weight: 600;
            color: #4a9eff;
        }
        
        .booking-date {
            color: #b0b0b0;
            font-size: 0.9rem;
        }
        
        .booking-details {
            color: #b0b0b0;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #666;
        }
        
        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .header-actions {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>🔥 Smart LPG</h3>
        </div>
        <nav class="sidebar-menu">
            <ul>
                <li><a href="user_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="home.php">Home</a></li>
                <li><a href="#" onclick="showProfile()">Profile</a></li>
                <li><a href="#" onclick="showUsageTracker()">Usage Tracker</a></li>
                <li><a href="#" onclick="showCalculator()">Calculator</a></li>
                <li><a href="#" onclick="showBookings()">My Bookings</a></li>
                <li><a href="#" onclick="showNotifications()">Notifications</a></li>
                <li><a href="../php/auth.php?action=logout">Logout</a></li>
            </ul>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="dashboard-header">
            <div>
                <h1>User Dashboard</h1>
                <p class="welcome-message">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
            </div>
            <div class="header-actions">
                <a href="home.php" class="btn-secondary">🏠 Home</a>
                <a href="../php/auth.php?action=logout" class="btn-secondary">🚪 Logout</a>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="quick-stats">
            <div class="quick-stat-card">
                <div class="quick-stat-value" style="color: <?php echo $gasStatusColor; ?>">
                    <span class="status-indicator" style="background-color: <?php echo $gasStatusColor; ?>"></span>
                    <?php echo $gasStatus; ?>
                </div>
                <div class="quick-stat-label">Gas Status</div>
            </div>
            
            <div class="quick-stat-card">
                <div class="quick-stat-value" style="color: #4a9eff">
                    <?php echo $remainingDays; ?> days
                </div>
                <div class="quick-stat-label">Remaining Days</div>
            </div>
            
            <div class="quick-stat-card">
                <div class="quick-stat-value" style="color: #ffc107">
                    <?php echo count($bookings); ?>
                </div>
                <div class="quick-stat-label">Total Bookings</div>
            </div>
            
            <div class="quick-stat-card">
                <div class="quick-stat-value" style="color: #28a745">
                    <?php echo count(array_filter($notifications, function($n) { return !$n['is_read']; })); ?>
                </div>
                <div class="quick-stat-label">Unread Notifications</div>
            </div>
        </div>
        
        <!-- Main Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Profile Card -->
            <div class="card" id="profile-card">
                <h3>👤 Profile Information</h3>
                <div class="profile-info">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($userData['name'] ?? 'N/A'); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($userData['email'] ?? 'N/A'); ?></p>
                    <p><strong>Connection ID:</strong> <?php echo htmlspecialchars($connection_id); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($userData['phone'] ?? 'Not provided'); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($userData['address'] ?? 'Not provided'); ?></p>
                </div>
            </div>
            
            <!-- Usage Tracker -->
            <div class="card" id="usage-tracker-card">
                <h3>📊 LPG Usage Tracker</h3>
                <form class="form-container" id="usageForm">
                    <div class="form-group">
                        <label for="last_refill_date">Last Refill Date</label>
                        <input type="date" id="last_refill_date" name="last_refill_date" 
                               value="<?php echo $userData['last_refill_date'] ?? date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="estimated_days">Estimated Duration (days)</label>
                            <input type="number" id="estimated_days" name="estimated_days" 
                                   value="<?php echo $userData['estimated_days'] ?? 30; ?>" min="1" max="365" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="family_members">Family Members</label>
                            <input type="number" id="family_members" name="family_members" 
                                   value="<?php echo $userData['family_members'] ?? 1; ?>" min="1" max="20" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="daily_usage">Daily Usage (kg)</label>
                        <input type="number" id="daily_usage" name="daily_usage" step="0.01" 
                               value="<?php echo $userData['daily_usage'] ?? 0.50; ?>" min="0.1" max="5" required>
                    </div>
                    
                    <div class="result-display">
                        <p><strong>Remaining Days:</strong> <span id="remaining_days_display"><?php echo $remainingDays; ?></span> days</p>
                    </div>
                    
                    <button type="submit" class="btn">Update Usage</button>
                </form>
            </div>
            
            <!-- LPG Calculator -->
            <div class="card" id="calculator-card">
                <h3>🧮 LPG Calculator</h3>
                <form class="calculator-form" id="calculatorForm">
                    <div class="form-group">
                        <label for="calc_family_members">Number of Family Members</label>
                        <input type="number" id="calc_family_members" min="1" max="20" value="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="calc_daily_usage">Daily Usage per Person (kg)</label>
                        <input type="number" id="calc_daily_usage" step="0.01" min="0.1" max="5" value="0.50" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cylinder_price">Cylinder Price (₹)</label>
                        <input type="number" id="cylinder_price" step="0.01" min="0" max="2000" value="850.00" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cylinder_capacity">Cylinder Capacity (kg)</label>
                        <input type="number" id="cylinder_capacity" step="0.1" min="5" max="50" value="14.2" required>
                    </div>
                    
                    <button type="button" class="btn" onclick="calculateLPGCost()">Calculate Cost & Usage</button>
                    
                    <div class="result-display" id="calculatorResult" style="display: none;">
                        <p><strong>📅 Estimated Cylinder Duration:</strong> <span id="estimated_duration">0</span> days</p>
                        <p><strong>⚖️ Total Daily Usage:</strong> <span id="total_daily_usage">0</span> kg</p>
                        <p><strong>💰 Cost per Day:</strong> ₹<span id="cost_per_day">0</span></p>
                        <p><strong>📊 Cost per Month:</strong> ₹<span id="cost_per_month">0</span></p>
                        <p><strong>🎯 Efficiency Score:</strong> <span id="efficiency_score">0</span>%</p>
                    </div>
                </form>
            </div>
            
            <!-- Booking System -->
            <div class="card" id="booking-card">
                <h3>📅 Booking System</h3>
                <div class="booking-card">
                    <p>Request a new LPG cylinder refill</p>
                    <button class="booking-btn" onclick="requestBooking()" id="bookingBtn">
                        🚚 Request New Cylinder
                    </button>
                    <div id="bookingStatus"></div>
                </div>
            </div>
            
            <!-- Recent Bookings -->
            <div class="card" id="bookings-card">
                <h3>📋 Recent Bookings</h3>
                <div id="bookingsList">
                    <?php if (empty($bookings)): ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">📦</div>
                            <p>No bookings yet</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <div class="booking-item">
                                <div class="booking-header">
                                    <span class="booking-id">#<?php echo $booking['booking_id']; ?></span>
                                    <span class="booking-date"><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></span>
                                </div>
                                <div class="booking-details">
                                    Status: <span class="status <?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span>
                                </div>
                                <?php if ($booking['delivery_date']): ?>
                                    <div class="booking-details">
                                        Delivery: <?php echo date('M d, Y', strtotime($booking['delivery_date'])); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($booking['notes']): ?>
                                    <div class="booking-details">
                                        Note: <?php echo htmlspecialchars($booking['notes']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Notifications -->
            <div class="card" id="notifications-card">
                <h3>🔔 Notifications</h3>
                <div id="notificationsList">
                    <?php if (empty($notifications)): ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">🔕</div>
                            <p>No notifications</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($notifications as $notification): ?>
                            <div class="notification-item <?php echo $notification['type']; ?>">
                                <div class="notification-title"><?php echo htmlspecialchars($notification['title']); ?></div>
                                <div class="notification-message"><?php echo htmlspecialchars($notification['message']); ?></div>
                                <div class="notification-time"><?php echo date('M d, Y h:i A', strtotime($notification['created_at'])); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../js/script.js"></script>
    <script>
        // Show specific card function
        function showCard(cardId) {
            document.querySelectorAll('.card').forEach(card => {
                card.style.display = 'none';
            });
            document.getElementById(cardId).style.display = 'block';
        }
        
        // Navigation functions
        function showProfile() {
            showCard('profile-card');
        }
        
        function showUsageTracker() {
            showCard('usage-tracker-card');
        }
        
        function showCalculator() {
            showCard('calculator-card');
        }
        
        function showBookings() {
            showCard('bookings-card');
        }
        
        function showNotifications() {
            showCard('notifications-card');
        }
        
        // Usage form submission
        document.getElementById('usageForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            data.action = 'update_gas_usage';
            
            fetch('../php/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showAlert('success', result.message);
                    document.getElementById('remaining_days_display').textContent = result.remaining_days || 0;
                    location.reload();
                } else {
                    showAlert('danger', result.message);
                }
            })
            .catch(error => {
                showAlert('danger', 'An error occurred. Please try again.');
            });
        });
        
        // Calculator form
        document.getElementById('calculatorForm').addEventListener('submit', function(e) {
            e.preventDefault();
            calculateLPGUsage();
        });
        
        // Check for pending bookings
        function checkPendingBooking() {
            <?php foreach ($bookings as $booking): ?>
                <?php if ($booking['status'] === 'pending'): ?>
                    document.getElementById('bookingBtn').disabled = true;
                    document.getElementById('bookingBtn').textContent = '⏳ Pending Booking';
                    document.getElementById('bookingStatus').innerHTML = '<p style="color: #ffc107; margin-top: 1rem;">You have a pending booking request.</p>';
                    break;
                <?php endif; ?>
            <?php endforeach; ?>
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            checkPendingBooking();
            calculateRemainingDays();
        });
    </script>
</body>
</html>
