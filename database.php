<?php
// --- DATABASE CONFIGURATION ---
$host = '127.0.0.1'; // Change to InfinityFree DB Host in production
$db_name = 'gym_db'; // Change to InfinityFree DB Name in production
$user = 'root';      // Change to InfinityFree DB User in production
$pass = '';          // Change to InfinityFree DB Password in production

try {
    // Connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Create users table if it doesn't exist (helpful for initial setup)
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
