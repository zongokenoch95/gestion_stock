<?php

require_once 'core/Controller.php';
require_once 'app/models/CategorieModel.php';

class CategorieController extends Controller {

    private $categorieModel;

    public function __construct() {
        $this->isAuthenticated();
        $this->isGerant();
        $this->categorieModel = new CategorieModel();
    }

    public function index() {
        $categories = $this->categorieModel->findAllWithParent();
        $this->render('categories/index', ['categories' => $categories]);
    }

    public function create() {
        $error = null;
        $principales = $this->categorieModel->findPrincipales();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $id_parent = !empty($_POST['id_parent']) ? $_POST['id_parent'] : null;

            if (empty($nom)) {
                $error = "Le nom est obligatoire.";
            } else {
                $this->categorieModel->create([
                    'nom'       => $nom,
                    'id_parent' => $id_parent
                ]);
                $this->redirect('categories');
            }
        }

        $this->render('categories/create', [
            'error'      => $error,
            'principales' => $principales
        ]);
    }

    public function delete($id) {
        $this->categorieModel->delete($id);
        $this->redirect('categories');
    }
}

$controller = new CategorieController();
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