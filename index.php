<?php

// Démarrer la session
session_start();

// Charger la configuration
require_once 'config/database.php';

// Récupérer la page demandée
$page = $_GET['page'] ?? 'dashboard';

// Router simple
switch ($page) {
    case 'dashboard':
        require_once 'app/controllers/DashboardController.php';
        break;
    case 'login':
        require_once 'app/controllers/AuthController.php';
        break;
    default:
        require_once 'app/views/404.php';
        break;
}