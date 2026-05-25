<?php
/**
 * Database Configuration
 * Taste Buds Catering Management System
 * 
 * PDO connection configuration for taste_buds_db
 * All queries must use prepared statements to prevent SQL injection
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'taste_buds_db');
define('DB_PORT', '3306');

// PDO DSN
$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

// PDO Options
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Throw exceptions on error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Fetch as associative array
    PDO::ATTR_EMULATE_PREPARES   => false,                    // Use native prepared statements
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Log error and display user-friendly message
    error_log('Database Connection Error: ' . $e->getMessage());
    die('Unable to connect to database. Please contact the administrator.');
}

return $pdo;
?>
