// JavaScript for Smart LPG Management System

// DOM Elements
const sidebar = document.querySelector('.sidebar');
const menuToggle = document.querySelector('.menu-toggle');
const mainContent = document.querySelector('.main-content');

// Mobile Menu Toggle
function toggleSidebar() {
    sidebar.classList.toggle('active');
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Set current date in forms
    setCurrentDate();
    
    // Initialize tooltips
    initializeTooltips();
    
    // Auto-hide alerts after 5 seconds
    autoHideAlerts();
    
    // Form validations
    initializeFormValidations();
    
    // Chart initialization
    if (typeof Chart !== 'undefined') {
        initializeCharts();
    }
});

// Set current date
function setCurrentDate() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    const today = new Date().toISOString().split('T')[0];
    
    dateInputs.forEach(input => {
        if (!input.value) {
            input.value = today;
        }
    });
}

// Initialize tooltips
function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            showTooltip(this);
        });
        
        element.addEventListener('mouseleave', function() {
            hideTooltip();
        });
    });
}

// Show tooltip
function showTooltip(element) {
    const tooltipText = element.getAttribute('data-tooltip');
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = tooltipText;
    
    document.body.appendChild(tooltip);
    
    const rect = element.getBoundingClientRect();
    tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
    
    setTimeout(() => tooltip.classList.add('show'), 10);
}

// Hide tooltip
function hideTooltip() {
    const tooltip = document.querySelector('.tooltip');
    if (tooltip) {
        tooltip.remove();
    }
}

// Auto-hide alerts
function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
}

// Form validations
function initializeFormValidations() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

// Validate form
function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            showInputError(input, 'This field is required');
            isValid = false;
        } else {
            clearInputError(input);
        }
        
        // Email validation
        if (input.type === 'email' && input.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(input.value)) {
                showInputError(input, 'Please enter a valid email address');
                isValid = false;
            }
        }
        
        // Number validation
        if (input.type === 'number' && input.value) {
            const num = parseFloat(input.value);
            const min = parseFloat(input.getAttribute('min'));
            const max = parseFloat(input.getAttribute('max'));
            
            if (min && num < min) {
                showInputError(input, `Minimum value is ${min}`);
                isValid = false;
            }
            
            if (max && num > max) {
                showInputError(input, `Maximum value is ${max}`);
                isValid = false;
            }
        }
    });
    
    return isValid;
}

// Show input error
function showInputError(input, message) {
    clearInputError(input);
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'input-error';
    errorDiv.textContent = message;
    
    input.parentNode.appendChild(errorDiv);
    input.classList.add('error');
}

// Clear input error
function clearInputError(input) {
    const errorDiv = input.parentNode.querySelector('.input-error');
    if (errorDiv) {
        errorDiv.remove();
    }
    input.classList.remove('error');
}

// LPG Calculator
function calculateLPGUsage() {
    const familyMembers = parseInt(document.getElementById('family_members').value);
    const dailyUsage = parseFloat(document.getElementById('daily_usage').value);
    
    if (familyMembers && dailyUsage) {
        // Standard LPG cylinder: 14.2 kg
        const cylinderCapacity = 14.2;
        const totalDailyUsage = familyMembers * dailyUsage;
        const estimatedDays = Math.floor(cylinderCapacity / totalDailyUsage);
        
        document.getElementById('estimated_days').value = estimatedDays;
        
        // Show warning if less than 7 days
        if (estimatedDays < 7) {
            showAlert('warning', 'Your cylinder will run out soon! Consider booking a refill.');
        }
    }
}

// Enhanced LPG Cost Calculator
function calculateLPGCost() {
    const familyMembers = parseInt(document.getElementById('calc_family_members').value);
    const dailyUsage = parseFloat(document.getElementById('calc_daily_usage').value);
    const cylinderPrice = parseFloat(document.getElementById('cylinder_price').value);
    const cylinderCapacity = parseFloat(document.getElementById('cylinder_capacity').value);
    
    if (familyMembers && dailyUsage && cylinderPrice && cylinderCapacity) {
        const totalDailyUsage = familyMembers * dailyUsage;
        const estimatedDays = Math.floor(cylinderCapacity / totalDailyUsage);
        const costPerDay = (cylinderPrice / estimatedDays).toFixed(2);
        const costPerMonth = (costPerDay * 30).toFixed(2);
        
        // Calculate efficiency score (based on usage patterns)
        const idealDailyUsage = cylinderCapacity / 30; // Ideal: cylinder lasts 30 days
        const efficiencyScore = Math.min(100, Math.max(0, 
            ((idealDailyUsage / totalDailyUsage) * 100).toFixed(1)
        ));
        
        // Display results
        document.getElementById('estimated_duration').textContent = estimatedDays;
        document.getElementById('total_daily_usage').textContent = totalDailyUsage.toFixed(2);
        document.getElementById('cost_per_day').textContent = costPerDay;
        document.getElementById('cost_per_month').textContent = costPerMonth;
        document.getElementById('efficiency_score').textContent = efficiencyScore;
        
        // Show result section
        document.getElementById('calculatorResult').style.display = 'block';
        
        // Provide recommendations based on efficiency
        if (efficiencyScore < 50) {
            showAlert('warning', '⚠️ High usage detected! Consider reducing consumption to save costs.');
        } else if (efficiencyScore > 80) {
            showAlert('success', '✅ Excellent efficiency! Your LPG usage is very optimal.');
        }
        
        // Cost analysis
        if (costPerMonth > 2000) {
            showAlert('warning', '💰 High monthly cost! Consider optimizing usage.');
        } else if (costPerMonth < 500) {
            showAlert('success', '💚 Great value! Your monthly LPG cost is very reasonable.');
        }
    } else {
        showAlert('danger', 'Please fill in all fields correctly.');
    }
}

// Calculate remaining days
function calculateRemainingDays() {
    const lastRefillDate = new Date(document.getElementById('last_refill_date').value);
    const estimatedDays = parseInt(document.getElementById('estimated_days').value);
    
    if (lastRefillDate && estimatedDays) {
        const today = new Date();
        const daysSinceRefill = Math.floor((today - lastRefillDate) / (1000 * 60 * 60 * 24));
        const remainingDays = estimatedDays - daysSinceRefill;
        
        document.getElementById('remaining_days').value = remainingDays;
        
        // Show alerts based on remaining days
        if (remainingDays <= 0) {
            showAlert('danger', 'Your cylinder is empty! Book a refill immediately.');
        } else if (remainingDays <= 3) {
            showAlert('warning', 'Your cylinder will run out in ' + remainingDays + ' days!');
        } else if (remainingDays <= 7) {
            showAlert('warning', 'Your cylinder will run out in ' + remainingDays + ' days.');
        }
    }
}

// Show alert
function showAlert(type, message) {
    const existingAlert = document.querySelector('.alert');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.textContent = message;
    
    const container = document.querySelector('.main-content');
    container.insertBefore(alert, container.firstChild);
    
    autoHideAlerts();
}

// Booking functions
function requestBooking() {
    const userId = document.getElementById('user_id').value;
    
    if (confirm('Are you sure you want to request a new cylinder?')) {
        // Send AJAX request to create booking
        fetch('../php/booking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=request_booking&user_id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', 'Booking request submitted successfully!');
                setTimeout(() => location.reload(), 2000);
            } else {
                showAlert('danger', data.message || 'Failed to submit booking request.');
            }
        })
        .catch(error => {
            showAlert('danger', 'An error occurred. Please try again.');
        });
    }
}

// Admin booking management
function updateBookingStatus(bookingId, status) {
    if (confirm(`Are you sure you want to ${status} this booking?`)) {
        fetch('../php/booking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=update_status&booking_id=${bookingId}&status=${status}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', `Booking ${status} successfully!`);
                setTimeout(() => location.reload(), 2000);
            } else {
                showAlert('danger', data.message || 'Failed to update booking.');
            }
        })
        .catch(error => {
            showAlert('danger', 'An error occurred. Please try again.');
        });
    }
}

// User management
function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        fetch('../php/user_management.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=delete_user&user_id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', 'User deleted successfully!');
                setTimeout(() => location.reload(), 2000);
            } else {
                showAlert('danger', data.message || 'Failed to delete user.');
            }
        })
        .catch(error => {
            showAlert('danger', 'An error occurred. Please try again.');
        });
    }
}

// Initialize Charts
function initializeCharts() {
    // Monthly Usage Chart
    const usageCtx = document.getElementById('usageChart');
    if (usageCtx) {
        new Chart(usageCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Monthly Gas Usage (kg)',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: '#4a9eff',
                    backgroundColor: 'rgba(74, 158, 255, 0.1)',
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
    }
    
    // Booking Trends Chart
    const bookingCtx = document.getElementById('bookingChart');
    if (bookingCtx) {
        new Chart(bookingCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Bookings',
                    data: [5, 8, 12, 7, 9, 15],
                    backgroundColor: '#4a9eff',
                    borderColor: '#0066cc',
                    borderWidth: 1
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
    }
}

// Smooth scrolling for landing page
function smoothScroll(targetId) {
    const target = document.getElementById(targetId);
    if (target) {
        target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// Print function for reports
function printReport() {
    window.print();
}

// Export data to CSV
function exportToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    const rows = table.querySelectorAll('tr');
    const csv = [];
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        cols.forEach(col => {
            rowData.push(col.textContent.trim());
        });
        csv.push(rowData.join(','));
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.setAttribute('hidden', '');
    a.setAttribute('href', url);
    a.setAttribute('download', filename);
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}

// Dark mode toggle (if needed)
function toggleDarkMode() {
    document.body.classList.toggle('light-mode');
    const isDarkMode = !document.body.classList.contains('light-mode');
    localStorage.setItem('darkMode', isDarkMode);
}

// Load dark mode preference
function loadDarkModePreference() {
    const darkMode = localStorage.getItem('darkMode') === 'true';
    if (!darkMode) {
        document.body.classList.add('light-mode');
    }
}

// Initialize dark mode
loadDarkModePreference();
