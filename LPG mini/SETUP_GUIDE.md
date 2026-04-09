# Smart LPG Management System - Setup & Execution Guide

## 📋 Table of Contents
1. [System Requirements](#system-requirements)
2. [Project Structure](#project-structure)
3. [Database Setup](#database-setup)
4. [XAMPP Installation](#xampp-installation)
5. [Project Setup](#project-setup)
6. [Running the Application](#running-the-application)
7. [Demo Accounts](#demo-accounts)
8. [Features Overview](#features-overview)
9. [Troubleshooting](#troubleshooting)
10. [Project Documentation](#project-documentation)

---

## 🔧 System Requirements

### Minimum Requirements:
- **Operating System**: Windows 10/11, macOS 10.14+, or Linux (Ubuntu 18.04+)
- **RAM**: 4GB minimum (8GB recommended)
- **Storage**: 2GB free space
- **Web Browser**: Chrome 90+, Firefox 88+, Safari 14+, or Edge 90+

### Software Required:
- **XAMPP** (or any Apache + MySQL + PHP stack)
- **PHP Version**: 7.4 or higher
- **MySQL Version**: 5.7 or higher
- **Apache**: 2.4 or higher

---

## 📁 Project Structure

```
LPG mini/
├── README.md                    # Project overview
├── SETUP_GUIDE.md              # This setup guide
├── database_setup.sql          # Database schema and sample data
├── index.php                   # Login page
├── css/
│   └── style.css              # Complete dark theme CSS
├── js/
│   └── script.js              # JavaScript functionality
├── php/
│   ├── auth.php               # Authentication system
│   ├── booking.php            # Booking management
│   └── user_management.php    # User management (admin)
├── config/
│   ├── database.php           # Database connection
│   └── auth.php               # Authentication functions
└── pages/
    ├── home.php               # Landing page after login
    ├── user_dashboard.php     # User dashboard
    └── admin_dashboard.php    # Admin dashboard with analytics
```

---

## 🗄️ Database Setup

### Step 1: Create Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click on "New" in the left sidebar
3. Enter database name: `lpg_management`
4. Click "Create"

### Step 2: Import Database Schema
1. Select the `lpg_management` database
2. Click on "Import" tab
3. Choose the `database_setup.sql` file from the project folder
4. Click "Go" to import

### Step 3: Verify Tables
After successful import, you should see these tables:
- `users` - User accounts and authentication
- `gas_usage` - LPG usage tracking data
- `bookings` - Booking requests and status
- `notifications` - User notifications

### Default Data Included:
- **Admin Account**: admin@lpg.com / admin123
- **Sample Users**: 3 test user accounts
- **Sample Data**: Gas usage records and booking history

---

## 📥 XAMPP Installation

### For Windows:
1. Download XAMPP from https://www.apachefriends.org
2. Run the installer (choose Apache and MySQL components)
3. Install to `C:\xampp` (recommended)
4. Start XAMPP Control Panel

### For macOS:
1. Download XAMPP for macOS
2. Open the downloaded DMG file
3. Drag XAMPP to Applications folder
4. Open XAMPP Control from Applications

### For Linux:
```bash
# Download XAMPP
wget https://www.apachefriends.org/xampp-files/7.4.29/xampp-linux-x64-7.4.29-0-installer.run

# Make executable
chmod +x xampp-linux-x64-7.4.29-0-installer.run

# Run installer
sudo ./xampp-linux-x64-7.4.29-0-installer.run
```

---

## ⚙️ Project Setup

### Step 1: Place Project Files
1. Navigate to XAMPP htdocs directory:
   - **Windows**: `C:\xampp\htdocs`
   - **macOS**: `/Applications/XAMPP/htdocs`
   - **Linux**: `/opt/lampp/htdocs`

2. Copy the entire `LPG mini` folder to htdocs

### Step 2: Configure Database Connection
Open `config/database.php` and verify settings:
```php
private $host = "localhost";
private $username = "root";
private $password = ""; // Default XAMPP has no password
private $database = "lpg_management";
```

### Step 3: Set File Permissions (Linux/macOS)
```bash
chmod -R 755 "/path/to/htdocs/LPG mini"
chmod -R 777 "/path/to/htdocs/LPG mini/php"
```

---

## 🚀 Running the Application

### Step 1: Start XAMPP Services
1. Open XAMPP Control Panel
2. Start Apache service
3. Start MySQL service
4. Verify both services show green status

### Step 2: Access the Application
Open your web browser and navigate to:
```
http://localhost/LPG mini/
```

### Step 3: Login
Use the demo accounts provided below to access the system.

---

## 👤 Demo Accounts

### Admin Account:
- **Email**: admin@lpg.com
- **Password**: admin123
- **Access**: Full admin dashboard with user management

### User Accounts:
1. **Email**: john@example.com
   - **Password**: password
   - **Connection ID**: LPG001

2. **Email**: jane@example.com
   - **Password**: password
   - **Connection ID**: LPG002

3. **Email**: alice@example.com
   - **Password**: password
   - **Connection ID**: LPG003

### Quick Login:
Click on any demo account on the login page to auto-fill credentials.

---

## 🌟 Features Overview

### 🔐 Authentication System
- Secure login with password hashing
- Role-based access control (Admin/User)
- Session management
- Password-protected routes

### 👤 User Dashboard Features
- **Profile Management**: View and edit personal information
- **Usage Tracking**: Monitor LPG consumption and remaining days
- **LPG Calculator**: Calculate cylinder duration based on family size
- **Booking System**: Request new cylinder refills
- **Notifications**: Real-time alerts for gas levels and booking status
- **Responsive Design**: Works on desktop, tablet, and mobile

### 🛠️ Admin Dashboard Features
- **User Management**: Add, edit, and delete user accounts
- **Booking Management**: Approve/reject booking requests
- **Analytics Dashboard**: Charts and statistics
- **System Overview**: Total users, bookings, and usage data
- **Data Visualization**: Monthly trends and status distribution

### 📊 Data Visualization
- **Chart.js Integration**: Beautiful, interactive charts
- **Monthly Booking Trends**: Line chart showing booking patterns
- **Status Distribution**: Doughnut chart for booking status
- **Real-time Statistics**: Dynamic data updates

### 🎨 UI/UX Features
- **Dark Theme**: Modern, eye-friendly dark mode design
- **Responsive Layout**: Mobile-first approach
- **Smooth Animations**: CSS transitions and JavaScript effects
- **Interactive Elements**: Hover states and micro-interactions
- **Professional Design**: Clean, modern interface

---

## 🔧 Troubleshooting

### Common Issues and Solutions:

#### 1. "Database Connection Failed"
**Problem**: Cannot connect to MySQL database
**Solutions**:
- Verify MySQL service is running in XAMPP
- Check database credentials in `config/database.php`
- Ensure database `lpg_management` exists
- Test connection via phpMyAdmin

#### 2. "404 Not Found" Error
**Problem**: Page not found error
**Solutions**:
- Verify Apache service is running
- Check project folder name in htdocs
- Ensure URL is correct: `http://localhost/LPG mini/`
- Check .htaccess file (if present)

#### 3. "Blank White Page"
**Problem**: Page loads but shows blank screen
**Solutions**:
- Enable PHP error display in `php.ini`
- Check file permissions
- Verify PHP syntax in files
- Check Apache error logs

#### 4. "Charts Not Displaying"
**Problem**: Chart.js charts not rendering
**Solutions**:
- Check internet connection (Chart.js loads from CDN)
- Verify console for JavaScript errors
- Ensure Chart.js library is properly included
- Check data format being passed to charts

#### 5. "Login Not Working"
**Problem**: Cannot login with correct credentials
**Solutions**:
- Verify user exists in database
- Check password hashing in database
- Clear browser cookies and cache
- Ensure session path is writable

### Debug Mode:
To enable error reporting, add this to the top of PHP files:
```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

---

## 📚 Project Documentation

### Code Structure:
- **MVC Pattern**: Separated logic (PHP), presentation (HTML/CSS), and behavior (JavaScript)
- **Modular Design**: Reusable components and functions
- **Security**: Input validation, SQL injection prevention, XSS protection
- **Performance**: Optimized queries and efficient code structure

### Database Design:
- **Normalized Schema**: Reduced data redundancy
- **Foreign Keys**: Data integrity maintained
- **Indexes**: Optimized for performance
- **Stored Procedures**: Complex operations encapsulated

### Security Features:
- **Password Hashing**: Using PHP's password_hash() function
- **SQL Injection Prevention**: Prepared statements with PDO
- **XSS Protection**: Input sanitization and output encoding
- **Session Security**: Proper session management and timeout
- **Access Control**: Role-based permissions

### API Endpoints:
- **Authentication**: `/php/auth.php`
- **Booking Management**: `/php/booking.php`
- **User Management**: `/php/user_management.php`

### Frontend Technologies:
- **HTML5**: Semantic markup and modern features
- **CSS3**: Flexbox, Grid, animations, and custom properties
- **JavaScript**: ES6+ features, AJAX, and DOM manipulation
- **Chart.js**: Data visualization library

---

## 🚀 Next Steps & Enhancements

### Potential Improvements:
1. **Mobile App**: React Native or Flutter app
2. **Email Notifications**: SMTP integration for alerts
3. **Payment Gateway**: Online payment for bookings
4. **GPS Tracking**: Delivery tracking system
5. **API Documentation**: RESTful API for third-party integration
6. **Multi-language Support**: Internationalization
7. **Advanced Analytics**: Machine learning for usage prediction
8. **Cloud Deployment**: AWS, Azure, or Google Cloud

### Learning Opportunities:
- **Database Optimization**: Advanced MySQL techniques
- **Security Hardening**: OWASP best practices
- **Performance Tuning**: Caching and optimization
- **DevOps**: CI/CD pipeline setup
- **Testing**: Unit tests and integration tests

---

## 📞 Support

For any issues or questions:
1. Check this troubleshooting guide
2. Review the code comments
3. Test with demo accounts
4. Verify XAMPP configuration
5. Check browser console for errors

---

## 🎉 Congratulations!

You have successfully set up the **Smart LPG Management System**! This project demonstrates:

✅ **Full-Stack Development**: PHP backend with modern frontend
✅ **Database Design**: Normalized MySQL schema
✅ **User Authentication**: Secure login system
✅ **Role-Based Access**: Admin and user dashboards
✅ **Data Visualization**: Interactive charts with Chart.js
✅ **Responsive Design**: Mobile-friendly interface
✅ **Modern UI/UX**: Dark theme with smooth animations
✅ **Real-World Features**: Booking system, notifications, analytics

This project is perfect for:
- College mini-projects
- Portfolio development
- Learning full-stack development
- Understanding web application architecture

Happy coding! 🚀
