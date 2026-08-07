<?php
class AuthController {
    private $user;
    
    public function __construct($user) {
        $this->user = $user;
        if (session_status() === PHP_SESSION_NONE) session_start();
    }
    
    public function showLogin() {
        require_once 'views/login.php';
    }
    
    public function login() {
        $user = $this->user->login($_POST['username'], $_POST['password']);
        if ($user) {
            $_SESSION['user'] = $user;
            header('Location: index.php?page=dashboard');
        } else {
            $_SESSION['error'] = 'Invalid credentials';
            header('Location: index.php?page=login');
        }
    }
    
    public function showRegister() {
        require_once 'views/register.php';
    }
    
    public function register() {
        if ($this->user->register($_POST['username'], $_POST['email'], $_POST['password'], $_POST['full_name'])) {
            $_SESSION['success'] = 'Registration successful. Please login.';
            header('Location: index.php?page=login');
        } else {
            $_SESSION['error'] = 'Username or email already exists';
            header('Location: index.php?page=register');
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: index.php?page=login');
    }
}