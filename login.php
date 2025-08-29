<?php  
session_start();  
require 'db_connect.php';  

$error = '';  
$username = '';  

// Check if user is already logged in  
if (isset($_SESSION['user_id'])) {  
    // Redirect to appropriate page based on role
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");  
    } else {
        header("Location: index.php");  
    }
    exit();  
}  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {  
    $username = trim($_POST['username']);  
    $password = $_POST['password'];  

    // Basic validation  
    if (empty($username) || empty($password)) {  
        $error = 'Both username and password are required';  
    } else {  
        // Prepare SQL to prevent SQL injection  
        $stmt = $db->prepare("SELECT id, username, password_hash, role FROM users WHERE username = ?");  
        $stmt->execute([$username]);  
        $user = $stmt->fetch();  

        // Verify password  
        if ($user && password_verify($password, $user['password_hash'])) {  
            // Authentication successful  
            $ip = $_SERVER['REMOTE_ADDR'];  
            $userAgent = $_SERVER['HTTP_USER_AGENT'];  

            // Record login attempt  
            $stmt = $db->prepare("  
                INSERT INTO user_logins (user_id, ip_address, user_agent, success)  
                VALUES (?, ?, ?, ?)  
            ");  
            $stmt->execute([$user['id'], $ip, $userAgent, true]);  
            $_SESSION['user_id'] = $user['id'];  
            $_SESSION['username'] = $user['username'];  
            $_SESSION['role'] = $user['role'];  

            // Remember me functionality (optional)  
            if (isset($_POST['remember'])) {  
                $token = bin2hex(random_bytes(32));  
                $expiry = time() + 60 * 60 * 24 * 30; // 30 days  
                  
                // Store token in database  
                $stmt = $db->prepare("UPDATE users SET remember_token = ?, token_expiry = ? WHERE id = ?");  
                $stmt->execute([$token, date('Y-m-d H:i:s', $expiry), $user['id']]);  
                  
                // Set cookie  
                setcookie('remember', $token, $expiry, '/');  
            }  
              
            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");  
            } else {
                header("Location: index.php");  
            }
            exit();  
        } else {  
            $error = 'Invalid username or password';  
        }  
    }  
}  
?>  
<!DOCTYPE html>  
<html lang="en">  
<head>  
  <meta charset="UTF-8" />  
  <title>Login - WeatherApp</title>  
  <link rel="stylesheet" href="css/login.css" />  
</head>  
<body>    
  <img src="images/world.svg" class="form-bg-map" alt="world map" />    
  <div class="container">  
    <h2>Login</h2>  
    <?php if (!empty($error)): ?>  
      <div class="error-message"><?= htmlspecialchars($error) ?></div>  
    <?php endif; ?>  

    <form method="POST" autocomplete="on">  
      <label for="username">Username</label>  
      <input type="text" id="username" name="username"   
             value="<?= htmlspecialchars($username) ?>"   
             autocomplete="username" placeholder="Enter your username" required />  

      <label for="password">Password</label>  
      <input type="password" id="password" name="password"   
             autocomplete="current-password" placeholder="Enter your password" required />  
             
      <button type="submit">Log In</button>  
    </form>  
    <p>Don't have an account? <a href="signup.php">Sign Up</a></p>  
    <!-- <p class="forgot-password"><a href="forgot_password.php">Forgot password?</a></p> -->
  </div>  
</body>  
</html>