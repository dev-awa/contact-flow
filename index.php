<?php
/**
 * ContactFlow - Main Entry Point
 * 
 * This file serves as the front controller for the application.
 * All requests are routed through this file.
 * 
 * @package ContactFlow
 * @version 1.0.0
 */

// Define base paths for the application
define('BASE_PATH', __DIR__);
define('BASE_URL', 'http://localhost/contactflow');

// Enable error reporting for development environment
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Load database configuration
require_once BASE_PATH . '/config/database.php';

// Temporary welcome message
// This will be replaced with proper routing in later phases
echo "ContactFlow is running successfully!";