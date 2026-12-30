<?php
    require_once("Config/database.php");
    require_once("App/Views/auth/logout.php");

    require_once("core/router.php");

    $router = new Router($conn);

    // Logout
   $router->post(
        'auth/logout', 
        'AuthController', 
        'logout'
    );
