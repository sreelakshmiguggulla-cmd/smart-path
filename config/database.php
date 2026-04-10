<?php
// ===============================================
// FILE: config/database.php (Create this file first)
// ===============================================
// Database configuration - save this as config/database.php
$host = 'localhost';
$dbname = 'learnsmart_db';
$username = 'root';  // Change according to your MySQL setup
$password = '';      // Change according to your MySQL setup

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>