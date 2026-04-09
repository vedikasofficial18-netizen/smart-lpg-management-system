<?php
// Admin Dashboard
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

// Get admin information
$admin_name = $_SESSION['name'];
$admin_email = $_SESSION['email'];

// Get statistics
require_once __DIR__ . '/../php/booking.php';
require_once __DIR__ . '/../php/user_management.php';

$bookingStats = getBookingStats();
$userStats = getUserStats();
$monthlyBookings = getMonthlyBookingData(6);

$stats = [
    'total_users' => $userStats['success'] ? $userStats['data']['total_users'] : 0,
    'total_bookings' => $bookingStats['success'] ? $bookingStats['data']['total_bookings'] : 0,
    'pending_bookings' => $bookingStats['success'] ? $bookingStats['data']['pending_bookings'] : 0,
    'approved_bookings' => $bookingStats['success'] ? $bookingStats['data']['approved_bookings'] : 0,
    'rejected_bookings' => $bookingStats['success'] ? $bookingStats['data']['rejected_bookings'] : 0,
    'delivered_bookings' => $bookingStats['success'] ? $bookingStats['data']['delivered_bookings'] : 0,
    'unique_users' => $bookingStats['success'] ? $bookingStats['data']['unique_users'] : 0,
    'regular_users' => $userStats['success'] ? $userStats['data']['total_regular_users'] : 0,
    'admin_users' => $userStats['success'] ? $userStats['data']['total_admins'] : 0,
    'new_users_month' => $userStats['success'] ? $userStats['data']['new_users_this_month'] : 0,
    'active_users_week' => $userStats['success'] ? $userStats['data']['active_users_this_week'] : 0
];

// Get recent bookings
$recentBookingsResult = getAllBookings('all', 10);
$recentBookings = $recentBookingsResult['success'] ? $recentBookingsResult['data'] : [];

// Get recent users
$recentUsersResult = getAllUsers('all', 10);
$recentUsers = $recentUsersResult['success'] ? $recentUsersResult['data'] : [];

// Get pending bookings for approval
$pendingBookingsResult = getAllBookings('pending', 20);
$pendingBookings = $pendingBookingsResult['success'] ? $pendingBookingsResult['data'] : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Smart LPG Management System</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='0.9em' font-size='90'>🔥</text></svg>">
    <style>
        .admin-header {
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
        
        .btn-primary {
            background: linear-gradient(45deg, #4a9eff, #0066cc);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(74, 158, 255, 0.4);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #4a9eff, #0066cc);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover::before {
            transform: scaleX(1);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(74, 158, 255, 0.3);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: block;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #4a9eff;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #b0b0b0;
            font-size: 1rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .chart-container {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .chart-title {
            color: #4a9eff;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .table-container {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow-x: auto;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .btn-sm {
            padding: 0.3rem 0.8rem;
            font-size: 0.8rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-approve {
            background: #28a745;
            color: white;
        }
        
        .btn-approve:hover {
            background: #218838;
        }
        
        .btn-reject {
            background: #dc3545;
            color: white;
        }
        
        .btn-reject:hover {
            background: #c82333;
        }
        
        .btn-view {
            background: #17a2b8;
            color: white;
        }
        
        .btn-view:hover {
            background: #138496;
        }
        
        .btn-delete {
            background: #6c757d;
            color: white;
        }
        
        .btn-delete:hover {
            background: #5a6268;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }
        
        .modal-content {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .modal-title {
            color: #4a9eff;
            font-size: 1.5rem;
        }
        
        .close {
            color: #b0b0b0;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .close:hover {
            color: #fff;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #b0b0b0;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4a9eff;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 20px rgba(74, 158, 255, 0.3);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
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
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
            <small>Admin Panel</small>
        </div>
        <nav class="sidebar-menu">
            <ul>
                <li><a href="admin_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="home.php">Home</a></li>
                <li><a href="#" onclick="showUsers()">Manage Users</a></li>
                <li><a href="#" onclick="showBookings()">Manage Bookings</a></li>
                <li><a href="#" onclick="showAnalytics()">Analytics</a></li>
                <li><a href="#" onclick="showAddUserModal()">Add User</a></li>
                <li><a href="../php/auth.php?action=logout">Logout</a></li>
            </ul>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="admin-header">
            <div>
                <h1>Admin Dashboard</h1>
                <p class="welcome-message">Welcome back, <?php echo htmlspecialchars($admin_name); ?>! 👨‍💼</p>
            </div>
            <div class="header-actions">
                <button class="btn-primary" onclick="showAddUserModal()">➕ Add User</button>
                <a href="home.php" class="btn-primary">🏠 Home</a>
                <a href="../php/auth.php?action=logout" class="btn-primary">🚪 Logout</a>
            </div>
        </div>
        
        <!-- Statistics Overview -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-icon">👥</span>
                <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">📦</span>
                <div class="stat-number"><?php echo $stats['total_bookings']; ?></div>
                <div class="stat-label">Total Bookings</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">⏳</span>
                <div class="stat-number"><?php echo $stats['pending_bookings']; ?></div>
                <div class="stat-label">Pending Bookings</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">✅</span>
                <div class="stat-number"><?php echo $stats['approved_bookings']; ?></div>
                <div class="stat-label">Approved Bookings</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">🚚</span>
                <div class="stat-number"><?php echo $stats['delivered_bookings']; ?></div>
                <div class="stat-label">Delivered Bookings</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">👤</span>
                <div class="stat-number"><?php echo $stats['regular_users']; ?></div>
                <div class="stat-label">Regular Users</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">🆕</span>
                <div class="stat-number"><?php echo $stats['new_users_month']; ?></div>
                <div class="stat-label">New Users (This Month)</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">📈</span>
                <div class="stat-number"><?php echo $stats['active_users_week']; ?></div>
                <div class="stat-label">Active Users (This Week)</div>
            </div>
        </div>
        
        <!-- Charts Section -->
        <div class="dashboard-grid">
            <div class="chart-container">
                <h3 class="chart-title">📊 Monthly Booking Trends</h3>
                <canvas id="bookingChart"></canvas>
            </div>
            
            <div class="chart-container">
                <h3 class="chart-title">📈 Booking Status Distribution</h3>
                <canvas id="statusChart"></canvas>
            </div>
        </div>
        
        <!-- Management Tables -->
        <div class="dashboard-grid">
            <!-- Pending Bookings -->
            <div class="table-container" id="pending-bookings-card">
                <h3>⏳ Pending Bookings</h3>
                <div id="pendingBookingsList">
                    <?php if (empty($pendingBookings)): ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">📋</div>
                            <p>No pending bookings</p>
                        </div>
                    <?php else: ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>User</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pendingBookings as $booking): ?>
                                    <tr>
                                        <td>#<?php echo $booking['booking_id']; ?></td>
                                        <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-sm btn-approve" onclick="updateBookingStatus(<?php echo $booking['booking_id']; ?>, 'approved')">✓</button>
                                                <button class="btn-sm btn-reject" onclick="updateBookingStatus(<?php echo $booking['booking_id']; ?>, 'rejected')">✗</button>
                                                <button class="btn-sm btn-view" onclick="viewBookingDetails(<?php echo $booking['booking_id']; ?>)">👁</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Users -->
            <div class="table-container" id="users-card">
                <h3>👥 Recent Users</h3>
                <div id="usersList">
                    <?php if (empty($recentUsers)): ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">👤</div>
                            <p>No users found</p>
                        </div>
                    <?php else: ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentUsers as $user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><span class="status <?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-sm btn-view" onclick="viewUserDetails(<?php echo $user['id']; ?>)">👁</button>
                                                <?php if ($user['role'] === 'user'): ?>
                                                    <button class="btn-sm btn-delete" onclick="deleteUser(<?php echo $user['id']; ?>)">🗑</button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Full Tables (Hidden by default) -->
        <div class="table-container" id="all-bookings-card" style="display: none;">
            <h3>📦 All Bookings</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>User</th>
                        <th>Status</th>
                        <th>Booking Date</th>
                        <th>Delivery Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentBookings as $booking): ?>
                        <tr>
                            <td>#<?php echo $booking['booking_id']; ?></td>
                            <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                            <td><span class="status <?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                            <td><?php echo $booking['delivery_date'] ? date('M d, Y', strtotime($booking['delivery_date'])) : 'N/A'; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-sm btn-view" onclick="viewBookingDetails(<?php echo $booking['booking_id']; ?>)">👁</button>
                                    <?php if ($booking['status'] === 'pending'): ?>
                                        <button class="btn-sm btn-approve" onclick="updateBookingStatus(<?php echo $booking['booking_id']; ?>, 'approved')">✓</button>
                                        <button class="btn-sm btn-reject" onclick="updateBookingStatus(<?php echo $booking['booking_id']; ?>, 'rejected')">✗</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="table-container" id="all-users-card" style="display: none;">
            <h3>👥 All Users</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Connection ID</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentUsers as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><span class="status <?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                            <td><?php echo $user['connection_id'] ? htmlspecialchars($user['connection_id']) : 'N/A'; ?></td>
                            <td><?php echo $user['phone'] ? htmlspecialchars($user['phone']) : 'N/A'; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-sm btn-view" onclick="viewUserDetails(<?php echo $user['id']; ?>)">👁</button>
                                    <?php if ($user['role'] === 'user'): ?>
                                        <button class="btn-sm btn-delete" onclick="deleteUser(<?php echo $user['id']; ?>)">🗑</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add User Modal -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Add New User</h2>
                <span class="close" onclick="closeModal('addUserModal')">&times;</span>
            </div>
            <form id="addUserForm">
                <div class="form-group">
                    <label for="newUserName">Name</label>
                    <input type="text" id="newUserName" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="newUserEmail">Email</label>
                    <input type="email" id="newUserEmail" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="newUserPassword">Password</label>
                    <input type="password" id="newUserPassword" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="newUserRole">Role</label>
                    <select id="newUserRole" name="role" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="newUserPhone">Phone</label>
                    <input type="tel" id="newUserPhone" name="phone">
                </div>
                
                <div class="form-group">
                    <label for="newUserAddress">Address</label>
                    <textarea id="newUserAddress" name="address"></textarea>
                </div>
                
                <button type="submit" class="btn">Add User</button>
            </form>
        </div>
    </div>
    
    <script src="../js/script.js"></script>
    <script>
        // Show specific section
        function showSection(sectionId) {
            document.querySelectorAll('.table-container, .chart-container').forEach(section => {
                section.style.display = 'none';
            });
            document.getElementById(sectionId).style.display = 'block';
        }
        
        // Navigation functions
        function showUsers() {
            showSection('all-users-card');
        }
        
        function showBookings() {
            showSection('all-bookings-card');
        }
        
        function showAnalytics() {
            document.querySelectorAll('.table-container').forEach(section => {
                section.style.display = 'none';
            });
            document.querySelectorAll('.chart-container').forEach(section => {
                section.style.display = 'block';
            });
        }
        
        // Modal functions
        function showAddUserModal() {
            document.getElementById('addUserModal').style.display = 'block';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
        
        // Add user form submission
        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            data.action = 'add_user';
            
            fetch('../php/user_management.php', {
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
                    closeModal('addUserModal');
                    this.reset();
                    location.reload();
                } else {
                    showAlert('danger', result.message);
                }
            })
            .catch(error => {
                showAlert('danger', 'An error occurred. Please try again.');
            });
        });
        
        // Update booking status
        function updateBookingStatus(bookingId, status) {
            const adminNotes = status === 'rejected' ? prompt('Please enter reason for rejection:') : '';
            
            if (status === 'rejected' && adminNotes === null) {
                return;
            }
            
            const data = {
                action: 'update_status',
                booking_id: bookingId,
                status: status,
                admin_notes: adminNotes
            };
            
            fetch('../php/booking.php', {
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
                    location.reload();
                } else {
                    showAlert('danger', result.message);
                }
            })
            .catch(error => {
                showAlert('danger', 'An error occurred. Please try again.');
            });
        }
        
        // Delete user
        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                const data = {
                    action: 'delete_user',
                    user_id: userId
                };
                
                fetch('../php/user_management.php', {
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
                        location.reload();
                    } else {
                        showAlert('danger', result.message);
                    }
                })
                .catch(error => {
                    showAlert('danger', 'An error occurred. Please try again.');
                });
            }
        }
        
        // View functions (placeholders for future implementation)
        function viewBookingDetails(bookingId) {
            alert('Booking details view - Feature coming soon!');
        }
        
        function viewUserDetails(userId) {
            alert('User details view - Feature coming soon!');
        }
        
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Booking trends chart
            const bookingCtx = document.getElementById('bookingChart').getContext('2d');
            new Chart(bookingCtx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode(array_column($monthlyBookings['data'] ?? [], 'month')); ?>,
                    datasets: [{
                        label: 'Total Bookings',
                        data: <?php echo json_encode(array_column($monthlyBookings['data'] ?? [], 'total_bookings')); ?>,
                        borderColor: '#4a9eff',
                        backgroundColor: 'rgba(74, 158, 255, 0.1)',
                        tension: 0.4
                    }, {
                        label: 'Approved',
                        data: <?php echo json_encode(array_column($monthlyBookings['data'] ?? [], 'approved')); ?>,
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#e0e0e0'
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                color: '#b0b0b0'
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        },
                        x: {
                            ticks: {
                                color: '#b0b0b0'
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            }
                        }
                    }
                }
            });
            
            // Status distribution chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Approved', 'Rejected', 'Delivered'],
                    datasets: [{
                        data: [
                            <?php echo $stats['pending_bookings']; ?>,
                            <?php echo $stats['approved_bookings']; ?>,
                            <?php echo $stats['rejected_bookings']; ?>,
                            <?php echo $stats['delivered_bookings']; ?>
                        ],
                        backgroundColor: [
                            '#ffc107',
                            '#28a745',
                            '#dc3545',
                            '#17a2b8'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#e0e0e0'
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
