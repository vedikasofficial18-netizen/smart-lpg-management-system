<?php
// Start session
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: pages/admin_dashboard.php");
    } else {
        header("Location: pages/user_dashboard.php");
    }
    exit();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    require_once __DIR__ . '/php/auth.php';
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $result = login($email, $password);
    
    if ($result['success']) {
        if ($result['role'] === 'admin') {
            header("Location: pages/admin_dashboard.php");
        } else {
            header("Location: pages/user_dashboard.php");
        }
        exit();
    } else {
        $error = $result['message'];
    }
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    require_once __DIR__ . '/php/auth.php';
    
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    
    // Validate passwords match
    if ($password !== $confirm_password) {
        $register_error = 'Passwords do not match!';
    } elseif (strlen($password) < 6) {
        $register_error = 'Password must be at least 6 characters long!';
    } else {
        $result = register($name, $email, $password, $phone, $address);
        
        if ($result['success']) {
            $register_success = $result['message'];
        } else {
            $register_error = $result['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart LPG Management System - Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='0.9em' font-size='90'>🔥</text></svg>">
</head>
<body class="login-container">
    <div class="login-card fade-in">
        <div class="login-header">
            <h2>🔥 Smart LPG</h2>
            <p>Management System</p>
        </div>
        
        <!-- Login Form -->
        <div id="loginForm" class="form-container">
            <?php if (isset($error)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           placeholder="Enter your email" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter your password">
                </div>
                
                <button type="submit" name="login" class="btn">Login</button>
            </form>
            
            <div class="form-footer">
                <p>Don't have an account? <a href="#" onclick="toggleForm()">Register here</a></p>
            </div>
        </div>
        
        <!-- Registration Form -->
        <div id="registerForm" class="form-container" style="display: none;">
            <?php if (isset($register_error)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($register_error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($register_success)): ?>
                <div class="alert alert-success" style="text-align: center; margin-bottom: 1rem;">
                    <?php echo htmlspecialchars($register_success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="reg_name">Full Name</label>
                    <input type="text" id="reg_name" name="name" required 
                           placeholder="Enter your full name"
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="reg_email">Email Address</label>
                    <input type="email" id="reg_email" name="email" required 
                           placeholder="Enter your email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="reg_password">Password</label>
                    <input type="password" id="reg_password" name="password" required 
                           placeholder="Enter password (min 6 characters)">
                </div>
                
                <div class="form-group">
                    <label for="reg_confirm_password">Confirm Password</label>
                    <input type="password" id="reg_confirm_password" name="confirm_password" required 
                           placeholder="Confirm your password">
                </div>
                
                <div class="form-group">
                    <label for="reg_phone">Phone Number</label>
                    <input type="tel" id="reg_phone" name="phone" 
                           placeholder="Enter your phone number"
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="reg_address">Address</label>
                    <textarea id="reg_address" name="address" rows="2" 
                              placeholder="Enter your address"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                </div>
                
                <button type="submit" name="register" class="btn">Register</button>
            </form>
            
            <div class="form-footer">
                <p>Already have an account? <a href="#" onclick="toggleForm()">Login here</a></p>
            </div>
        </div>
        
        <!-- Demo Accounts -->
        <div class="demo-accounts">
            <h4>Demo Accounts</h4>
            <div class="demo-account">
                <strong>Admin:</strong> admin@lpg.com / admin123
            </div>
            <div class="demo-account">
                <strong>User:</strong> john@example.com / password
            </div>
        </div>
    </div>
    
    <script>
        // Toggle between login and registration forms
        function toggleForm() {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            
            if (loginForm.style.display === 'none') {
                loginForm.style.display = 'block';
                registerForm.style.display = 'none';
            } else {
                loginForm.style.display = 'none';
                registerForm.style.display = 'block';
            }
        }
        
        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            // Login form validation
            const loginForm = document.querySelector('#loginForm form');
            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    const email = document.getElementById('email').value;
                    const password = document.getElementById('password').value;
                    
                    if (!email || !password) {
                        e.preventDefault();
                        alert('Please fill in all fields');
                        return false;
                    }
                    
                    // Basic email validation
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(email)) {
                        e.preventDefault();
                        alert('Please enter a valid email address');
                        return false;
                    }
                });
            }
            
            // Registration form validation
            const registerForm = document.querySelector('#registerForm form');
            if (registerForm) {
                registerForm.addEventListener('submit', function(e) {
                    const name = document.getElementById('reg_name').value;
                    const email = document.getElementById('reg_email').value;
                    const password = document.getElementById('reg_password').value;
                    const confirmPassword = document.getElementById('reg_confirm_password').value;
                    
                    if (!name || !email || !password || !confirmPassword) {
                        e.preventDefault();
                        alert('Please fill in all required fields');
                        return false;
                    }
                    
                    // Basic email validation
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(email)) {
                        e.preventDefault();
                        alert('Please enter a valid email address');
                        return false;
                    }
                    
                    // Password validation
                    if (password.length < 6) {
                        e.preventDefault();
                        alert('Password must be at least 6 characters long');
                        return false;
                    }
                    
                    if (password !== confirmPassword) {
                        e.preventDefault();
                        alert('Passwords do not match');
                        return false;
                    }
                });
            }
            
            // Auto-fill demo accounts on click
            document.querySelectorAll('.demo-account').forEach(function(element) {
                element.style.cursor = 'pointer';
                element.addEventListener('click', function() {
                    const text = this.textContent;
                    const emailMatch = text.match(/(\S+@\S+)/);
                    const passwordMatch = text.match(/\/\s*(\S+)/);
                    
                    if (emailMatch && passwordMatch) {
                        document.getElementById('email').value = emailMatch[1];
                        document.getElementById('password').value = passwordMatch[1];
                        
                        // Show login form if register form is visible
                        if (document.getElementById('loginForm').style.display === 'none') {
                            toggleForm();
                        }
                    }
                });
            });
        });
    </script>
    
    <style>
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-header h2 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .login-header p {
            color: #b0b0b0;
            font-size: 1.1rem;
        }
        
        .form-container {
            margin-bottom: 2rem;
        }
        
        .form-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .form-footer a {
            color: #4a9eff;
            text-decoration: none;
            font-weight: 600;
        }
        
        .form-footer a:hover {
            text-decoration: underline;
        }
        
        .demo-accounts {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .demo-accounts h4 {
            color: #4a9eff;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .demo-account {
            background: rgba(74, 158, 255, 0.1);
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #b0b0b0;
            transition: all 0.3s ease;
        }
        
        .demo-account:hover {
            background: rgba(74, 158, 255, 0.2);
            color: #fff;
        }
        
        .demo-account strong {
            color: #4a9eff;
        }
        
        textarea {
            width: 100%;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
            resize: vertical;
            min-height: 60px;
        }
        
        textarea:focus {
            outline: none;
            border-color: #4a9eff;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 20px rgba(74, 158, 255, 0.3);
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #28a745;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            text-align: center;
        }
    </style>
</body>
</html>
