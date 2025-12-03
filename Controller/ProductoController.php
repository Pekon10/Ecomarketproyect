<?php
require_once __DIR__ . '/../Model/ProductoModel.php';
require_once __DIR__ . '/../Model/CategoriaModel.php';
require_once __DIR__ . '/../Model/ProveedorModel.php';

class ProductoController {
    private $model;
    private $catModel;
    private $provModel;

    public function __construct(){
        $this->model = new ProductoModel();
        $this->catModel = new CategoriaModel();
        $this->provModel = new ProveedorModel();
    }

    public function index(){
        if (!isset($_SESSION)) session_start();
        if (!isset($_SESSION['user'])) header('Location: index.php?action=login');
        $productos = $this->model->getAll();
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/productos/listar.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function create(){
        if (!isset($_SESSION)) session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST['nombre'], (int)$_POST['id_categoria'], (int)$_POST['id_proveedor'], (float)$_POST['precio'], (int)$_POST['stock']);
            header('Location: index.php?action=productos'); exit;
        }
        $cats = $this->catModel->getAll();
        $provs = $this->provModel->getAll();
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/productos/form.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function edit($id){
        if (!isset($_SESSION)) session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST['nombre'], (int)$_POST['id_categoria'], (int)$_POST['id_proveedor'], (float)$_POST['precio'], (int)$_POST['stock']);
            header('Location: index.php?action=productos'); exit;
        }
        $producto = $this->model->getById($id);
        $cats = $this->catModel->getAll();
        $provs = $this->provModel->getAll();
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/productos/form.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function delete($id){
        $this->model->delete($id);
        header('Location: index.php?action=productos'); exit;
    }
}
