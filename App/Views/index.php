<?php

$route = $_GET['route'] ?? '';
$authRoutes = ['register', 'member-login', 'staff-login', 'login', 'switch-role'];

if (in_array($route, $authRoutes, true)) {
    header('Location: ../../index.php?route=' . rawurlencode($route));
    exit;
}