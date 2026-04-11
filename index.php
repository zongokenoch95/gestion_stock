<?php

session_start();

require_once 'config/database.php';

$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'login':
        require_once 'app/controllers/AuthController.php';
        break;
    case 'logout':
        require_once 'app/controllers/AuthController.php';
        break;
    case 'dashboard':
        require_once 'app/controllers/DashboardController.php';
        break;
    default:
        require_once 'app/views/404.php';
        break;
}