<?php
/**
 * Authentication Controller
 * 
 * Handles user registration, login, logout, and session management.
 */

class AuthController {
    private $userModel;
    
    /**
     * Constructor - initialize user model
     * 
     * @param User $userModel User model instance
     */
    public function __construct($userModel) {
        $this->userModel = $userModel;
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Display login page
     */
    public function showLogin() {
        // If already logged in, redirect to dashboard
        if ($this->userModel->isLoggedIn()) {
            header('Location: /contactflow/dashboard');
            exit;
        }
        
        require_once BASE_PATH . '/views/auth/login.php';
    }
    
    /**
     * Process login form submission
     */
    public function login() {
        // Check if form was submitted
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /contactflow/login');
            exit;
        }
        
        // Validate input
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'Username and password are required';
            header('Location: /contactflow/login');
            exit;
        }
        
        // Attempt login
        $user = $this->userModel->login($username, $password);
        
        if ($user) {
            // Login successful - store user data in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            
            header('Location: /contactflow/dashboard');
            exit;
        } else {
            // Login failed
            $_SESSION['error'] = 'Invalid username or password';
            header('Location: /contactflow/login');
            exit;
        }
    }
    
    /**
     * Display registration page
     */
    public function showRegister() {
        // If already logged in, redirect to dashboard
        if ($this->userModel->isLoggedIn()) {
            header('Location: /contactflow/dashboard');
            exit;
        }
        
        require_once BASE_PATH . '/views/auth/register.php';
    }
    
    /**
     * Process registration form submission
     */
    public function register() {
        // Check if form was submitted
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /contactflow/register');
            exit;
        }
        
        // Validate input
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $full_name = trim($_POST['full_name'] ?? '');
        
        // Validation rules
        $errors = [];
        
        if (empty($username) || strlen($username) < 3) {
            $errors[] = 'Username must be at least 3 characters';
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required';
        }
        
        if (empty($password) || strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        }
        
        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match';
        }
        
        if (empty($full_name)) {
            $errors[] = 'Full name is required';
        }
        
        // If errors exist, redirect back with error messages
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            header('Location: /contactflow/register');
            exit;
        }
        
        // Attempt registration
        $userId = $this->userModel->register($username, $email, $password, $full_name);
        
        if ($userId) {
            // Registration successful - auto login
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            $_SESSION['full_name'] = $full_name;
            
            header('Location: /contactflow/dashboard');
            exit;
        } else {
            // Registration failed (username or email already exists)
            $_SESSION['error'] = 'Username or email already exists';
            $_SESSION['old_input'] = $_POST;
            header('Location: /contactflow/register');
            exit;
        }
    }
    
    /**
     * Process logout
     */
    public function logout() {
        // Destroy session
        $_SESSION = array();
        session_destroy();
        
        // Redirect to login page
        header('Location: /contactflow/login');
        exit;
    }
}