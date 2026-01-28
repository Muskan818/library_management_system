<?php
/**
 * Database Configuration
 * Uses PDO for secure database connections
 * 
 * NOTE: Database credentials are hardcoded (no .env file used)
 */

// Database credentials (hardcoded)
$host = 'localhost';
$database = 'library_management_system';
$user = 'root';
$password = '';

try {
    $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}
?>