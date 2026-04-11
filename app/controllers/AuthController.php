<?php

require_once 'core/Controller.php';
require_once 'app/models/UserModel.php';

class AuthController extends Controller {

    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function index() {
        // Si déjà connecté, rediriger vers dashboard
        if (isset($_SESSION['user_id'])) {
            $this->redirect('dashboard');
        }

        // Traitement du formulaire
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($email) || empty($password)) {
                $error = "Veuillez remplir tous les champs.";
            } else {
                $user = $this->userModel->findByEmail($email);

                if ($user && $this->userModel->verifyPassword($password, $user['mot_de_passe'])) {
                    // Connexion réussie
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['user_nom']  = $user['nom'];
                    $_SESSION['user_role'] = $user['role'];
                    $this->redirect('dashboard');
                } else {
                    $error = "Email ou mot de passe incorrect.";
                }
            }
        }

        $this->render('auth/login', ['error' => $error]);
    }

    public function logout() {
        session_destroy();
        $this->redirect('login');
    }
}

$controller = new AuthController();

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $controller->logout();
} else {
    $controller->index();
}