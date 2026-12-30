<?php
    require_once("/Config/database.php");

    // Logout
   $router->post(
        'auth/logout', 
        'AuthController', 
        'logout'
    );
