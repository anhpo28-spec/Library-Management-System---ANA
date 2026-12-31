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

        // Dispatch request
        public function dispatch($route)
        {
            $route = trim($route, '/');
            $requestMethod = $_SERVER['REQUEST_METHOD'];

            foreach ($this->routes as $routePattern => $target) {

                $pattern = preg_quote($routePattern, '#');

                $pattern = preg_replace(
                    '/\\\\\{[a-zA-Z_][a-zA-Z0-9_]*\\\\\}/',
                    '([^/]+)',
                    $pattern
                );

                if (preg_match('#^' . $pattern . '$#', $route, $matches)) {

                    // Check HTTP method
                    if ($requestMethod !== $target['http_method']) {
                        http_response_code(405);
                        exit('405 - Method Not Allowed');
                    }

                    array_shift($matches);

                    $controllerName = $target['controller'];
                    $methodName = $target['method'];

                    // Controller file path
                    $controllerFile = dirname(__DIR__)
                        . '/App/Controller/'
                        . $controllerName
                        . '.php';

                    if (!file_exists($controllerFile)) {
                        http_response_code(500);
                        exit('Controller file not found');
                    }

                    require_once $controllerFile;

                    if (!class_exists($controllerName)) {
                        http_response_code(500);
                        exit('Controller class not found');
                    }

                    $controller = new $controllerName($this->db);

                    if (!method_exists($controller, $methodName)) {
                        http_response_code(500);
                        exit('Controller method not found');
                    }

                    call_user_func_array(
                        [$controller, $methodName],
                        $matches
                    );

                    return;
                }
            }

            http_response_code(404);
            echo '404 - Page Not Found!';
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