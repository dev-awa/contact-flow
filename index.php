<?php
require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Contact.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/ContactController.php';

session_start();

$userModel = new User($pdo);
$contactModel = new Contact($pdo);
$auth = new AuthController($userModel);
$contact = new ContactController($contactModel);

$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->login();
        } else {
            $auth->showLogin();
        }
        break;
        
    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->register();
        } else {
            $auth->showRegister();
        }
        break;
        
    case 'logout':
        $auth->logout();
        break;
        
    case 'dashboard':
        $contact->dashboard();
        break;
        
    case 'contacts':
        $action = $_GET['action'] ?? 'index';
        $id = $_GET['id'] ?? null;
        
        if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $contact->store();
        } elseif ($action === 'create') {
            $contact->create();
        } elseif ($action === 'edit' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $contact->update($id);
            } else {
                $contact->edit($id);
            }
        } elseif ($action === 'delete' && $id) {
            $contact->delete($id);
        } elseif ($action === 'show' && $id) {
            $contact->show($id);
        } else {
            $contact->index();
        }
        break;
        
    default:
        header('Location: index.php?page=login');
}