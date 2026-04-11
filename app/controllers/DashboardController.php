<?php

require_once 'core/Controller.php';

class DashboardController extends Controller {

    public function __construct() {
        $this->isAuthenticated();
    }

    public function index() {
        $this->render('dashboard');
    }
}

$controller = new DashboardController();
$controller->index(); // ✅ appel d'une méthode publique