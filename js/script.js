document.addEventListener('DOMContentLoaded', function() {
    // Check Redis status
    checkRedisStatus();

    // Registration form validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const email = document.getElementById('email').value;
            
            // Email validation
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                e.preventDefault();
                showMessage('Please enter a valid email address!', 'error');
                return false;
            }
            
            // Password validation
            if (password !== confirmPassword) {
                e.preventDefault();
                showMessage('Passwords do not match!', 'error');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                showMessage('Password must be at least 6 characters long!', 'error');
                return false;
            }
        });
    }

    // Profile form validation
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value;
            const age = document.getElementById('age').value;
            
            // Phone validation
            if (phone && !/^\d{10}$/.test(phone)) {
                e.preventDefault();
                showMessage('Please enter a valid 10-digit phone number!', 'error');
                return false;
            }
            
            // Age validation
            if (age && (age < 1 || age > 120)) {
                e.preventDefault();
                showMessage('Please enter a valid age (1-120)!', 'error');
                return false;
            }
        });
    }

    // Show success/error messages from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('registration') && urlParams.get('registration') === 'success') {
        showMessage('Registration successful! Please login.', 'success');
    }
    if (urlParams.has('update') && urlParams.get('update') === 'success') {
        showMessage('Profile updated successfully!', 'success');
    }
    if (urlParams.has('error')) {
        showMessage('Login failed. Please check your credentials.', 'error');
    }
    if (urlParams.has('logout') && urlParams.get('logout') === 'success') {
        showMessage('Logged out successfully!', 'success');
    }

    function showMessage(message, type) {
        // Remove existing messages
        const existingMessages = document.querySelectorAll('.message-temp');
        existingMessages.forEach(msg => msg.remove());

        const messageDiv = document.createElement('div');
        messageDiv.className = `message-temp ${type}-message`;
        messageDiv.textContent = message;
        
        const container = document.querySelector('.form-container, .profile-container, .welcome-container');
        if (container) {
            container.insertBefore(messageDiv, container.firstChild);
            
            // Remove message after 5 seconds
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.remove();
                }
            }, 5000);
        }
    }

    function checkRedisStatus() {
        // For now, we'll simulate Redis status check
        // In a real application, you'd make an AJAX call to check Redis status
        const statusElement = document.getElementById('redisStatus');
        if (statusElement) {
            // Simulate Redis check - in real app, call redis_status.php
            setTimeout(() => {
                statusElement.textContent = 'Connected';
                statusElement.style.color = '#28a745';
            }, 1000);
        }
    }
});

// Password strength indicator
function checkPasswordStrength(password) {
    const strength = {
        0: "Very Weak",
        1: "Weak",
        2: "Medium",
        3: "Strong",
        4: "Very Strong"
    };

    let score = 0;
    if (password.length >= 6) score++;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) score++;
    if (password.match(/\d/)) score++;
    if (password.match(/[^a-zA-Z\d]/)) score++;

    return strength[score];
}