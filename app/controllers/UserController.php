<?php

require_once 'core/Controller.php';
require_once 'app/models/UserModel.php';

class UserController extends Controller {

    private $userModel;

    public function __construct() {
        $this->isAuthenticated();
        $this->isGerant();
        $this->userModel = new UserModel();
    }

    public function index() {
        $users = $this->userModel->findAll();
        $this->render('users/index', ['users' => $users]);
    }

    public function create() {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom      = trim($_POST['nom'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $role     = $_POST['role'] ?? 'vendeur';

            if (empty($nom) || empty($email) || empty($password)) {
                $error = "Tous les champs obligatoires doivent être remplis.";
            } elseif ($this->userModel->findByEmail($email)) {
                $error = "Cet email est déjà utilisé.";
            } else {
                $this->userModel->create([
                    'nom'          => $nom,
                    'email'        => $email,
                    'mot_de_passe' => $password,
                    'role'         => $role
                ]);
                $this->redirect('users');
            }
        }

        $this->render('users/create', ['error' => $error]);
    }

    public function delete($id) {
        if ($id == $_SESSION['user_id']) {
            $this->redirect('users');
        }
        $this->userModel->delete($id);
        $this->redirect('users');
    }
}

$controller = new UserController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'delete':
        $controller->delete($_GET['id'] ?? 0);
        break;
    default:
        $controller->index();
        break;
}