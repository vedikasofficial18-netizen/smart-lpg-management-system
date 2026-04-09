<?php
// Home page after login
require_once __DIR__ . '/../config/auth.php';
requireLogin();

// Get user information
$user_name = $_SESSION['name'];
$user_role = $_SESSION['role'];
$user_email = $_SESSION['email'];
$connection_id = $_SESSION['connection_id'] ?? 'N/A';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Smart LPG Management System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='0.9em' font-size='90'>🔥</text></svg>">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
            padding: 6rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.5;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            background: linear-gradient(45deg, #4a9eff, #0066cc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            animation: fadeInUp 0.8s ease-out;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: #b0b0b0;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
        
        .user-welcome {
            background: rgba(74, 158, 255, 0.1);
            border: 1px solid rgba(74, 158, 255, 0.3);
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }
        
        .user-welcome h3 {
            color: #4a9eff;
            margin-bottom: 0.5rem;
        }
        
        .user-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .user-info-item {
            text-align: left;
        }
        
        .user-info-item strong {
            color: #fff;
            display: block;
            margin-bottom: 0.3rem;
        }
        
        .user-info-item span {
            color: #b0b0b0;
        }
        
        .cta-button {
            display: inline-block;
            background: linear-gradient(45deg, #4a9eff, #0066cc);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            animation: fadeInUp 0.8s ease-out 0.6s both;
            border: none;
            cursor: pointer;
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(74, 158, 255, 0.4);
        }
        
        .section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            font-size: 2.5rem;
            text-align: center;
            color: #4a9eff;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(45deg, #4a9eff, #0066cc);
            border-radius: 2px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .feature-card {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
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
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(74, 158, 255, 0.3);
        }
        
        .feature-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            display: block;
        }
        
        .feature-title {
            font-size: 1.5rem;
            color: #4a9eff;
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: #b0b0b0;
            line-height: 1.6;
        }
        
        .awareness-section {
            background: linear-gradient(135deg, #2a2a2a 0%, #1f1f1f 100%);
            margin: 2rem 0;
        }
        
        .awareness-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .awareness-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .awareness-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px);
        }
        
        .awareness-card h4 {
            color: #ffc107;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }
        
        .awareness-card p {
            color: #b0b0b0;
            line-height: 1.6;
        }
        
        .stats-section {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .stat-card {
            text-align: center;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            background: rgba(74, 158, 255, 0.1);
            border-color: #4a9eff;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #4a9eff;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #b0b0b0;
            font-size: 1.1rem;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .navigation-hint {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: rgba(74, 158, 255, 0.9);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .navigation-hint {
                bottom: 1rem;
                right: 1rem;
                left: 1rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to Smart LPG</h1>
            <p class="hero-subtitle">Your intelligent gas management solution</p>
            
            <div class="user-welcome">
                <h3>Welcome back, <?php echo htmlspecialchars($user_name); ?>! 👋</h3>
                <div class="user-info">
                    <div class="user-info-item">
                        <strong>Role:</strong>
                        <span><?php echo ucfirst($user_role); ?></span>
                    </div>
                    <div class="user-info-item">
                        <strong>Email:</strong>
                        <span><?php echo htmlspecialchars($user_email); ?></span>
                    </div>
                    <?php if ($connection_id !== 'N/A'): ?>
                    <div class="user-info-item">
                        <strong>Connection ID:</strong>
                        <span><?php echo htmlspecialchars($connection_id); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($user_role === 'admin'): ?>
                <a href="admin_dashboard.php" class="cta-button">Go to Admin Dashboard 📊</a>
            <?php else: ?>
                <a href="user_dashboard.php" class="cta-button">Go to Dashboard 🏠</a>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="section" id="features">
        <h2 class="section-title">System Features</h2>
        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-icon">📊</span>
                <h3 class="feature-title">Usage Tracking</h3>
                <p class="feature-description">
                    Monitor your LPG consumption in real-time with intelligent tracking algorithms and predictive analytics.
                </p>
            </div>
            
            <div class="feature-card">
                <span class="feature-icon">📅</span>
                <h3 class="feature-title">Smart Booking</h3>
                <p class="feature-description">
                    Request cylinder refills with just one click. Get instant notifications about booking status.
                </p>
            </div>
            
            <div class="feature-card">
                <span class="feature-icon">🔔</span>
                <h3 class="feature-title">Alerts & Reminders</h3>
                <p class="feature-description">
                    Receive timely alerts when your gas is running low. Never run out of LPG unexpectedly again.
                </p>
            </div>
            
            <div class="feature-card">
                <span class="feature-icon">📱</span>
                <h3 class="feature-title">Mobile Responsive</h3>
                <p class="feature-description">
                    Access your dashboard from any device. Our responsive design works perfectly on phones, tablets, and desktops.
                </p>
            </div>
            
            <div class="feature-card">
                <span class="feature-icon">🔒</span>
                <h3 class="feature-title">Secure & Private</h3>
                <p class="feature-description">
                    Your data is protected with industry-standard encryption and secure authentication protocols.
                </p>
            </div>
            
            <div class="feature-card">
                <span class="feature-icon">📈</span>
                <h3 class="feature-title">Analytics Dashboard</h3>
                <p class="feature-description">
                    View detailed usage statistics and trends with beautiful charts and comprehensive reports.
                </p>
            </div>
        </div>
    </section>
    
    <!-- LPG Awareness Section -->
    <section class="awareness-section section" id="awareness">
        <h2 class="section-title">LPG Safety & Awareness</h2>
        <div class="awareness-grid">
            <div class="awareness-card">
                <h4>⚠️ Safety First</h4>
                <p>
                    Always check for gas leaks using soap solution. Never use open flames to detect leaks. 
                    Ensure proper ventilation in your kitchen area.
                </p>
            </div>
            
            <div class="awareness-card">
                <h4>🔄 Regular Maintenance</h4>
                <p>
                    Get your LPG connections and appliances serviced regularly. Check hoses and regulators 
                    for wear and tear. Replace old equipment promptly.
                </p>
            </div>
            
            <div class="awareness-card">
                <h4>📝 Emergency Contacts</h4>
                <p>
                    Keep emergency numbers handy. Know how to shut off the gas supply in case of leaks. 
                    Install smoke detectors for additional safety.
                </p>
            </div>
            
            <div class="awareness-card">
                <h4>💡 Efficient Usage</h4>
                <p>
                    Use pressure cookers to reduce cooking time. Keep burners clean for efficient combustion. 
                    Plan meals to minimize gas wastage.
                </p>
            </div>
        </div>
    </section>
    
    <!-- Statistics Section -->
    <section class="stats-section section" id="stats">
        <h2 class="section-title">System Impact</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">1000+</div>
                <div class="stat-label">Happy Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">5000+</div>
                <div class="stat-label">Bookings Managed</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">99.9%</div>
                <div class="stat-label">Uptime</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Support Available</div>
            </div>
        </div>
    </section>
    
    <!-- Navigation Hint -->
    <div class="navigation-hint">
        <?php if ($user_role === 'admin'): ?>
            📊 Click "Go to Admin Dashboard" to manage users and bookings
        <?php else: ?>
            🏠 Click "Go to Dashboard" to manage your LPG usage
        <?php endif; ?>
    </div>
    
    <script>
        // Smooth scrolling for navigation
        function smoothScroll(targetId) {
            const target = document.getElementById(targetId);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
        
        // Add scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Observe all feature cards and awareness cards
        document.querySelectorAll('.feature-card, .awareness-card, .stat-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease-out';
            observer.observe(card);
        });
        
        // Hide navigation hint after scrolling
        let lastScrollTop = 0;
        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const navigationHint = document.querySelector('.navigation-hint');
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                navigationHint.style.opacity = '0';
                navigationHint.style.transform = 'translateY(100px)';
            } else {
                navigationHint.style.opacity = '1';
                navigationHint.style.transform = 'translateY(0)';
            }
            
            lastScrollTop = scrollTop;
        });
        
        // Add hover effects to stat cards
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.05)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
        
        // Countdown animation for stats
        function animateValue(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                element.textContent = value + (element.textContent.includes('+') ? '+' : '');
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }
        
        // Animate stats when they come into view
        const statNumbers = document.querySelectorAll('.stat-number');
        const statObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.animated) {
                    const text = entry.target.textContent;
                    const number = parseInt(text.replace(/\D/g, ''));
                    animateValue(entry.target, 0, number, 2000);
                    entry.target.animated = true;
                }
            });
        }, { threshold: 0.5 });
        
        statNumbers.forEach(stat => statObserver.observe(stat));
    </script>
</body>
</html>
