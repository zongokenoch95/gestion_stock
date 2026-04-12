<?php

session_start();

require_once 'config/database.php';

$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'login':
    case 'logout':
        require_once 'app/controllers/AuthController.php';
        break;
    case 'dashboard':
        require_once 'app/controllers/DashboardController.php';
        break;
    case 'users':
        require_once 'app/controllers/UserController.php';
        break;
    case 'categories':
        require_once 'app/controllers/CategorieController.php';
        break;
    default:
        require_once 'app/views/404.php';
        break;
}