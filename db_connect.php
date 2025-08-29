<?php
$host = 'localhost';
$dbname = 'weather';
$username = 'root'; // Change to your MySQL username
$password = '';     // Change to your MySQL password

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>