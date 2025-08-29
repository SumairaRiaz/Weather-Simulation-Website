<?php
require 'db_connect.php';

// Redirect to login if not authenticated
if (empty($_SESSION['user_id'])) {
    // Check for remember me cookie
    if (!empty($_COOKIE['remember'])) {
        $token = $_COOKIE['remember'];
        
        $stmt = $db->prepare("SELECT id, username FROM users WHERE remember_token = ? AND token_expiry > NOW()");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
        } else {
            header("Location: login.php");
            exit();
        }
    } else {
        header("Location: login.php");
        exit();
    }
}
?>