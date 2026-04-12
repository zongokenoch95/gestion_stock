<?php

class Controller {

    // Charger une vue
    protected function render($view, $data = []) {
    extract($data);
    require_once dirname(__DIR__) . "/app/views/{$view}.php";
}

    // Rediriger vers une page
    protected function redirect($page) {
        header("Location: index.php?page={$page}");
        exit();
    }

    // Vérifier si l'utilisateur est connecté
    protected function isAuthenticated() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
        }
    }

    // Vérifier si l'utilisateur est gérant
    protected function isGerant() {
        if ($_SESSION['user_role'] !== 'gerant') {
            $this->redirect('dashboard');
        }
    }
}