<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$route = $_GET['route'] ?? $_GET['action'] ?? '';

require_once __DIR__ . '/../App/Controller/AuthController/AuthController.php';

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
