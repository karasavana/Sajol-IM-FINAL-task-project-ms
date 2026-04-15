<?php
/**
 * Database Configuration - PDO Connection
 * 
 * Sets up PDO connection to MySQL with error handling
 * Uses prepared statements for security
 */

// Database credentials
$dbHost = 'localhost';
$dbName = 'project_track_db';
$dbUser = 'root';
$dbPass = '';

try {
    // Create PDO connection using MySQL driver
    $pdo = new PDO(
        "mysql:host=" . $dbHost . ";dbname=" . $dbName . ";charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Handle connection errors - show generic message
    die('Database connection failed. Please try again later.');
}

?>
