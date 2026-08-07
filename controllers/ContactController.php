<?php
class ContactController {
    private $contact;
    
    public function __construct($contact) {
        $this->contact = $contact;
        if (session_status() === PHP_SESSION_NONE) session_start();
    }
    
    private function checkAuth() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }
    
    public function dashboard() {
        $this->checkAuth();
        $contacts = $this->contact->getAll($_SESSION['user']['id']);
        require_once 'views/dashboard.php';
    }
    
    public function index() {
        $this->checkAuth();
        $contacts = $this->contact->getAll($_SESSION['user']['id']);
        require_once 'views/contacts.php';
    }
    
    public function create() {
        $this->checkAuth();
        require_once 'views/contact_add.php';
    }
    
    public function store() {
        $this->checkAuth();
        $this->contact->create([
            'user_id' => $_SESSION['user']['id'],
            'first_name' => $_POST['first_name'],
            'last_name' => $_POST['last_name'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email'],
            'address' => $_POST['address'],
            'birthday' => $_POST['birthday']
        ]);
        header('Location: index.php?page=contacts');
    }
    
    public function edit($id) {
        $this->checkAuth();
        $contact = $this->contact->getOne($id, $_SESSION['user']['id']);
        require_once 'views/contact_edit.php';
    }
    
    public function update($id) {
        $this->checkAuth();
        $this->contact->update($id, $_SESSION['user']['id'], [
            'first_name' => $_POST['first_name'],
            'last_name' => $_POST['last_name'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email'],
            'address' => $_POST['address'],
            'birthday' => $_POST['birthday']
        ]);
        header('Location: index.php?page=contacts');
    }
    
    public function delete($id) {
        $this->checkAuth();
        $this->contact->delete($id, $_SESSION['user']['id']);
        header('Location: index.php?page=contacts');
    }
    
    public function show($id) {
        $this->checkAuth();
        $contact = $this->contact->getOne($id, $_SESSION['user']['id']);
        require_once 'views/contact_view.php';
    }
}