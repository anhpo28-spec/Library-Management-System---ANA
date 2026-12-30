<?php
    require_once("Config/database.php");
    require_once __DIR__ . '/core/Router.php';
    require_once("App/Views/auth/logout.php");

    $router = new Router($conn);

    // Register
    $router->get(
        'auth/register',
        'AuthController',
        'register'
    );

    $router->post(
        'auth/register-submit',
        'AuthController',
        'registerSubmit'
    );


    // Logout
   $router->post(
        'auth/logout', 
        'AuthController', 
        'logout'
    );

    // Get URL
    $route = $_GET['url'] ?? '';

    // Dispatch route
    $router->dispatch($route);
