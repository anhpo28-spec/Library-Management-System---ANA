<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$route = $_GET['route'] ?? $_GET['action'] ?? '';

require_once __DIR__ . '/../App/Controller/AuthController/AuthController.php';  

require_once __DIR__ . '/../Config/database.php';
require_once __DIR__ . '/../App/Controller/book-back/bookadd-back.php';
require_once __DIR__ . '/../App/Controller/book-back/bookedit-back.php';

$action = $_GET['action'] ?? '';
$id = (int) ($_GET['id'] ?? 0);
//Book add
if ($action === 'book-add') {
    (new BookAddController(new Book($conn)))->add();
    exit;
}
//book edit
elseif ($action === 'book-edit') {
    (new BookEditController(new Book($conn)))->edit($id);
    exit;
} 
else {
    echo 'Không tìm thấy trang';
}

    class Router
    {
        private $routes = [];
        private $db;

        // Constructor
        public function __construct($db)
        {
            $this->db = $db;
        }

        // Register GET route
        public function get($route, $controller, $method)
        {
            $this->routes[$route] = [
                'controller' => $controller,
                'method' => $method,
                'http_method' => 'GET'
            ];
        }

        // Register POST route
        public function post($route, $controller, $method)
        {
            $this->routes[$route] = [
                'controller' => $controller,
                'method' => $method,
                'http_method' => 'POST'
            ];
        }
    }

     $authController = new AuthController();

    switch ($route) {
        case 'register':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $authController->register();
            } else {
                $authController->showRegister();
            }
            break;

        case 'member-login':
            $authController->showMemberLogin();
            break;

        case 'staff-login':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $authController->staffLogin();
            } else {
                $authController->showStaffLogin();
            }
            break;

        case 'login':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $authController->login();
            } else {
                $authController->showMemberLogin();
            }
            break;

        case 'switch-role':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $authController->switchRole();
            } else {
                header('Location: ./index.php?route=member-login');
            }
            break;

        case 'dashboard':
            require __DIR__ . '/../App/Views/dashboard/index.php';
            break;

        case 'books':
            require __DIR__ . '/../App/Views/index.php';
            break;

        default:
            $authController->showRegister();
            break;
    }   