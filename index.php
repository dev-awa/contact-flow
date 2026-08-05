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

// Start session for authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Simple routing
$url = $_GET['url'] ?? 'login';
$urlParts = explode('/', trim($url, '/'));
$controller = $urlParts[0] ?? 'login';
$action = $urlParts[1] ?? 'show';

// Load required files
require_once BASE_PATH . '/models/User.php';
require_once BASE_PATH . '/controllers/AuthController.php';

// Initialize model and controller
$userModel = new User($pdo);
$authController = new AuthController($userModel);

// Route to appropriate controller action
if ($controller === 'register') {
    if ($action === 'show' || $_SERVER['REQUEST_METHOD'] === 'GET') {
        $authController->showRegister();
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $authController->register();
    }
} elseif ($controller === 'login') {
    if ($action === 'show' || $_SERVER['REQUEST_METHOD'] === 'GET') {
        $authController->showLogin();
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $authController->login();
    }
} elseif ($controller === 'logout') {
    $authController->logout();
} elseif ($controller === 'dashboard') {
    // Temporary dashboard - will be replaced in later phases
    echo "<h1>Welcome to Dashboard</h1>";
    echo "<p>You are logged in as: " . htmlspecialchars($_SESSION['full_name'] ?? 'User') . "</p>";
    echo '<a href="/contactflow/logout">Logout</a>';
} else {
    // Default redirect to login
    header('Location: /contactflow/login');
    exit;
}