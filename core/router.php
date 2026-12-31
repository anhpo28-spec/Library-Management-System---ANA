<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../Config/database.php';

$action = $_GET['action'] ?? '';
$route = $_GET['route'] ?? $action;
$id = (int) ($_GET['id'] ?? 0);

// Book add / edit
if ($action === 'book-add') {
    require_once __DIR__ . '/../App/Controller/book-back/bookadd-back.php';
    (new BookAddController(new Book($conn)))->add();
    exit;
}
if ($action === 'book-edit') {
    require_once __DIR__ . '/../App/Controller/book-back/bookedit-back.php';
    (new BookEditController(new Book($conn)))->edit($id);
    exit;
}

require_once __DIR__ . '/../App/Controller/AuthController.php';

if ($route === '') {
    $route = isset($_SESSION['user_id']) ? 'dashboard' : 'member-login';
}

try {
    $authController = new AuthController();
    $isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

    switch ($route) {
        case 'register':
            $isPost ? $authController->register() : $authController->showRegister();
            break;
        case 'login':
        case 'member-login':
            $authController->login();
            break;
        case 'staff-login':
            $authController->staffLogin();
            break;
        case 'switch-role':
            $authController->switchRole();
            break;
        case 'logout':
            $isPost ? $authController->logout() : header('Location: auth.php');
            break;
        case 'dashboard':
            require __DIR__ . '/../App/Views/dashboard/index.php';
            break;
        case 'books':
            require __DIR__ . '/../App/Views/index.php';
            break;
        default:
            http_response_code(404);
            echo 'Không tìm thấy trang';
    }
} catch (mysqli_sql_exception $e) {
    error_log('Auth: ' . $e->getMessage());
    http_response_code(500);
    echo 'Lỗi database. Chi tiết nằm trong log lỗi của PHP.';
}
