<?php
/**
 * User Model
 * 
 * Handles all database operations related to users
 * including authentication, registration, and data retrieval.
 */

class User {
    private $pdo;
    
    /**
     * Constructor - initialize database connection
     * 
     * @param PDO $pdo Database connection object
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Register a new user
     * 
     * @param string $username Unique username
     * @param string $email Unique email address
     * @param string $password Plain text password (will be hashed)
     * @param string $full_name User's full name
     * @return bool|string Returns user ID on success, false on failure
     */
    public function register($username, $email, $password, $full_name) {
        // Check if username or email already exists
        $checkStmt = $this->pdo->prepare(
            "SELECT id FROM users WHERE username = ? OR email = ?"
        );
        $checkStmt->execute([$username, $email]);
        
        if ($checkStmt->rowCount() > 0) {
            return false; // User already exists
        }
        
        // Hash password using bcrypt
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $this->pdo->prepare(
            "INSERT INTO users (username, email, password, full_name) 
            VALUES (?, ?, ?, ?)"
        );
        
        if ($stmt->execute([$username, $email, $hashedPassword, $full_name])) {
            return $this->pdo->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Authenticate user login
     * 
     * @param string $username Username or email
     * @param string $password Plain text password
     * @return array|false Returns user data on success, false on failure
     */
    public function login($username, $password) {
        // Find user by username or email
        $stmt = $this->pdo->prepare(
            "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1"
        );
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        // Verify password
        if ($user && password_verify($password, $user['password'])) {
            // Remove password before returning
            unset($user['password']);
            return $user;
        }
        
        return false;
    }
    
    /**
     * Get user by ID
     * 
     * @param int $user_id User ID
     * @return array|false User data or false if not found
     */
    public function getById($user_id) {
        $stmt = $this->pdo->prepare(
            "SELECT id, username, email, full_name, created_at 
            FROM users WHERE id = ? LIMIT 1"
        );
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    }
    
    /**
     * Check if user is logged in
     * 
     * @return bool True if logged in, false otherwise
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}