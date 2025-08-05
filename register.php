<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitizeInput($_POST['full_name']);
    $is_seller = isset($_POST['is_seller']) ? 1 : 0;
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password) || empty($full_name)) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->rowCount() > 0) {
            $error = 'Username or email already exists.';
        } else {
            // Register user
            if (registerUser($conn, $username, $email, $password, $full_name)) {
                $success = 'Registration successful! Please sign in.';
                // Clear form data
                $_POST = array();
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - EtsyClone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px;
        }
        
        .auth-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 450px;
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 32px;
        }
        
        .auth-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
        }
        
        .auth-header p {
            color: #666;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #222;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e1e3df;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #222;
        }
        
        .form-group .input-icon {
            position: relative;
        }
        
        .form-group .input-icon i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }
        
        .form-group .input-icon input {
            padding-left: 44px;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin: 0;
        }
        
        .checkbox-group label {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        
        .auth-btn {
            width: 100%;
            background: #222;
            color: #fff;
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-bottom: 20px;
        }
        
        .auth-btn:hover {
            background: #000;
        }
        
        .auth-divider {
            text-align: center;
            margin: 24px 0;
            position: relative;
        }
        
        .auth-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e1e3df;
        }
        
        .auth-divider span {
            background: #fff;
            padding: 0 16px;
            color: #666;
            font-size: 14px;
        }
        
        .social-login {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .social-btn {
            flex: 1;
            padding: 12px;
            border: 1px solid #e1e3df;
            border-radius: 8px;
            background: #fff;
            color: #222;
            text-decoration: none;
            text-align: center;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.2s;
        }
        
        .social-btn:hover {
            background: #f5f5f5;
        }
        
        .auth-footer {
            text-align: center;
            font-size: 14px;
            color: #666;
        }
        
        .auth-footer a {
            color: #222;
            text-decoration: none;
            font-weight: 500;
        }
        
        .auth-footer a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .success-message {
            background: #d4e9d7;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }
        
        .strength-bar {
            height: 4px;
            background: #e1e3df;
            border-radius: 2px;
            margin-top: 4px;
            overflow: hidden;
        }
        
        .strength-fill {
            height: 100%;
            transition: width 0.3s, background-color 0.3s;
        }
        
        .strength-weak { background-color: #dc3545; }
        .strength-medium { background-color: #ffc107; }
        .strength-strong { background-color: #28a745; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Create account</h1>
                <p>Join our community of creators and buyers</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message"><?= $success ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="full_name" name="full_name" required value="<?= isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '' ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-icon">
                        <i class="fas fa-at"></i>
                        <input type="text" id="username" name="username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email address</label>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="password-strength">
                        <span id="strength-text">Password strength</span>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strength-fill"></div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="is_seller" name="is_seller" <?= isset($_POST['is_seller']) ? 'checked' : '' ?>>
                    <label for="is_seller">I want to sell items on EtsyClone</label>
                </div>
                
                <button type="submit" class="auth-btn">Create Account</button>
            </form>
            
            <div class="auth-divider">
                <span>or continue with</span>
            </div>
            
            <div class="social-login">
                <a href="#" class="social-btn">
                    <i class="fab fa-google"></i> Google
                </a>
                <a href="#" class="social-btn">
                    <i class="fab fa-facebook"></i> Facebook
                </a>
            </div>
            
            <div class="auth-footer">
                Already have an account? <a href="login.php">Sign in</a>
            </div>
        </div>
    </div>

    <script>
        // Form validation and password strength
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const usernameInput = document.getElementById('username');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            const fullNameInput = document.getElementById('full_name');
            
            // Password strength checker
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strength = checkPasswordStrength(password);
                updatePasswordStrength(strength);
            });
            
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Full name validation
                if (!fullNameInput.value.trim()) {
                    showFieldError(fullNameInput, 'Full name is required');
                    isValid = false;
                } else {
                    clearFieldError(fullNameInput);
                }
                
                // Username validation
                if (!usernameInput.value.trim()) {
                    showFieldError(usernameInput, 'Username is required');
                    isValid = false;
                } else if (usernameInput.value.length < 3) {
                    showFieldError(usernameInput, 'Username must be at least 3 characters');
                    isValid = false;
                } else {
                    clearFieldError(usernameInput);
                }
                
                // Email validation
                if (!emailInput.value.trim()) {
                    showFieldError(emailInput, 'Email is required');
                    isValid = false;
                } else if (!isValidEmail(emailInput.value)) {
                    showFieldError(emailInput, 'Please enter a valid email');
                    isValid = false;
                } else {
                    clearFieldError(emailInput);
                }
                
                // Password validation
                if (!passwordInput.value.trim()) {
                    showFieldError(passwordInput, 'Password is required');
                    isValid = false;
                } else if (passwordInput.value.length < 6) {
                    showFieldError(passwordInput, 'Password must be at least 6 characters');
                    isValid = false;
                } else {
                    clearFieldError(passwordInput);
                }
                
                // Confirm password validation
                if (!confirmPasswordInput.value.trim()) {
                    showFieldError(confirmPasswordInput, 'Please confirm your password');
                    isValid = false;
                } else if (passwordInput.value !== confirmPasswordInput.value) {
                    showFieldError(confirmPasswordInput, 'Passwords do not match');
                    isValid = false;
                } else {
                    clearFieldError(confirmPasswordInput);
                }
                
                if (!isValid) {
                    e.preventDefault();
                }
            });
            
            // Real-time validation
            fullNameInput.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    showFieldError(this, 'Full name is required');
                } else {
                    clearFieldError(this);
                }
            });
            
            usernameInput.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    showFieldError(this, 'Username is required');
                } else if (this.value.length < 3) {
                    showFieldError(this, 'Username must be at least 3 characters');
                } else {
                    clearFieldError(this);
                }
            });
            
            emailInput.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    showFieldError(this, 'Email is required');
                } else if (!isValidEmail(this.value)) {
                    showFieldError(this, 'Please enter a valid email');
                } else {
                    clearFieldError(this);
                }
            });
            
            passwordInput.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    showFieldError(this, 'Password is required');
                } else if (this.value.length < 6) {
                    showFieldError(this, 'Password must be at least 6 characters');
                } else {
                    clearFieldError(this);
                }
            });
            
            confirmPasswordInput.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    showFieldError(this, 'Please confirm your password');
                } else if (passwordInput.value !== this.value) {
                    showFieldError(this, 'Passwords do not match');
                } else {
                    clearFieldError(this);
                }
            });
        });
        
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function checkPasswordStrength(password) {
            let score = 0;
            
            if (password.length >= 8) score++;
            if (/[a-z]/.test(password)) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;
            
            if (score < 2) return 'weak';
            if (score < 4) return 'medium';
            return 'strong';
        }
        
        function updatePasswordStrength(strength) {
            const strengthText = document.getElementById('strength-text');
            const strengthFill = document.getElementById('strength-fill');
            
            let width, color, text;
            
            switch(strength) {
                case 'weak':
                    width = '33%';
                    color = '#dc3545';
                    text = 'Weak password';
                    break;
                case 'medium':
                    width = '66%';
                    color = '#ffc107';
                    text = 'Medium strength password';
                    break;
                case 'strong':
                    width = '100%';
                    color = '#28a745';
                    text = 'Strong password';
                    break;
                default:
                    width = '0%';
                    color = '#e1e3df';
                    text = 'Password strength';
            }
            
            strengthFill.style.width = width;
            strengthFill.style.backgroundColor = color;
            strengthText.textContent = text;
        }
        
        function showFieldError(input, message) {
            clearFieldError(input);
            
            const errorDiv = document.createElement('div');
            errorDiv.className = 'field-error';
            errorDiv.textContent = message;
            errorDiv.style.cssText = `
                color: #721c24;
                font-size: 12px;
                margin-top: 4px;
            `;
            
            input.parentNode.appendChild(errorDiv);
            input.style.borderColor = '#721c24';
        }
        
        function clearFieldError(input) {
            const existingError = input.parentNode.querySelector('.field-error');
            if (existingError) {
                existingError.remove();
            }
            input.style.borderColor = '#e1e3df';
        }
    </script>
</body>
</html> 