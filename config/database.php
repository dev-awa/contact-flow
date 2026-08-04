<?php
/**
 * Database Configuration File
 * 
 * This file contains database connection settings and initializes
 * PDO connection with proper error handling and security settings.
 */

// Database connection parameters
define('DB_HOST', 'localhost');
define('DB_NAME', 'contactflow_db');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Initialize PDO connection with secure options
 * 
 * - ERRMODE_EXCEPTION: Throws exceptions for database errors
 * - FETCH_ASSOC: Returns results as associative arrays
 * - EMULATE_PREPARES: Disabled for true prepared statements (security)
 */
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // Terminate script execution on connection failure
    die("Database connection failed: " . $e->getMessage());
}