<?php
session_start();
require 'db_connect.php';

// Initialize variables
$errors = [];
$username = $email = '';

// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Check if form was submitted (for server-side validation)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    // Check if email already exists with different username
    $stmt = $db->prepare("SELECT username FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $existing_user = $stmt->fetch();
    
    if ($existing_user && $existing_user['username'] !== $username) {
        $errors['email'] = 'This email is already registered with a different username';
    }
    
    // Validate password (server-side)
    if (strlen($password) < 8 || 
        !preg_match('/[A-Z]/', $password) || 
        !preg_match('/[0-9]/', $password) || 
        !preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors['password'] = 'Password must contain: 8+ chars, 1 uppercase, 1 number, 1 special char';
    }
    
    // If no errors, proceed with signup (you'll handle this in process_signup.php)
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Sign Up - WeatherApp</title>
  <link rel="stylesheet" href="css/signup.css" />
  <style>
    .error-message {
        color: #ff4444;
        font-size: 0.8em;
        margin-top: 5px;
        display: none;
    }
    input.invalid {
        border-color: #ff4444;
    }
  </style>
</head>
<body>
  <img src="images/world.svg" class="form-bg-map" alt="world map" />

  <div class="container">
    <h2>Sign Up</h2>
    
    <?php if (!empty($errors['general'])): ?>
      <div class="error-message"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>
    
    <form id="signup-form" action="process_signup.php" method="POST" autocomplete="on" novalidate>
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
      
      <label for="signup-username">Username</label>
      <input type="text" id="signup-username" name="username" 
             value="<?= htmlspecialchars($username) ?>" 
             autocomplete="username" placeholder="Choose a username" required />
      <div id="username-error" class="error-message"></div>

      <label for="signup-email">Email</label>
      <input type="email" id="signup-email" name="email" 
             value="<?= htmlspecialchars($email) ?>" 
             autocomplete="email" placeholder="Enter your email" required />
      <div id="email-error" class="error-message">
        <?= !empty($errors['email']) ? htmlspecialchars($errors['email']) : '' ?>
      </div>

      <label for="signup-password">Password</label>
      <input type="password" id="signup-password" name="password" 
             autocomplete="new-password" 
             placeholder="Min 8 chars with 1 number, 1 uppercase, 1 special" required />
      <div id="password-error" class="error-message">
        <?= !empty($errors['password']) ? htmlspecialchars($errors['password']) : '' ?>
      </div>

      <button type="submit" id="signup-button">Sign Up</button>
    </form>
    <p>Already have an account? <a href="login.php">Log In</a></p>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('signup-form');
        const emailInput = document.getElementById('signup-email');
        const passwordInput = document.getElementById('signup-password');
        const emailError = document.getElementById('email-error');
        const passwordError = document.getElementById('password-error');
        
        // Real-time email validation
        emailInput.addEventListener('input', function() {
            if (!emailInput.validity.valid) {
                emailError.textContent = 'Please enter a valid email address';
                emailError.style.display = 'block';
                emailInput.classList.add('invalid');
            } else {
                emailError.style.display = 'none';
                emailInput.classList.remove('invalid');
            }
        });
        
        // Real-time password validation
        passwordInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const errors = [];
            
            if (password.length < 8) errors.push('At least 8 characters');
            if (!/[A-Z]/.test(password)) errors.push('1 uppercase letter');
            if (!/[0-9]/.test(password)) errors.push('1 number');
            if (!/[^A-Za-z0-9]/.test(password)) errors.push('1 special character');
            
            if (errors.length > 0) {
                passwordError.textContent = 'Password requires: ' + errors.join(', ');
                passwordError.style.display = 'block';
                passwordInput.classList.add('invalid');
            } else {
                passwordError.style.display = 'none';
                passwordInput.classList.remove('invalid');
            }
        });
        
        // Form submission validation
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Email validation
            if (!emailInput.validity.valid) {
                emailError.textContent = 'Please enter a valid email address';
                emailError.style.display = 'block';
                emailInput.classList.add('invalid');
                isValid = false;
            }
            
            // Password validation
            const password = passwordInput.value;
            const errors = [];
            
            if (password.length < 8) errors.push('At least 8 characters');
            if (!/[A-Z]/.test(password)) errors.push('1 uppercase letter');
            if (!/[0-9]/.test(password)) errors.push('1 number');
            if (!/[^A-Za-z0-9]/.test(password)) errors.push('1 special character');
            
            if (errors.length > 0) {
                passwordError.textContent = 'Password requires: ' + errors.join(', ');
                passwordError.style.display = 'block';
                passwordInput.classList.add('invalid');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = form.querySelector('.invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });
  </script>
</body>
</html>