<?php
require_once __DIR__ . '/../Model/ProveedorModel.php';

class ProveedorController {
    private $model;
    public function __construct(){ $this->model = new ProveedorModel(); }

    public function index(){
        if (!isset($_SESSION)) session_start();
        if (!isset($_SESSION['user'])) header('Location: index.php?action=login');
        $list = $this->model->getAll();
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/proveedores/listar.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function create(){
        if (!isset($_SESSION)) session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST['nombre'], $_POST['ruc'], $_POST['telefono'], $_POST['direccion']);
            header('Location: index.php?action=proveedores'); exit;
        }
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/proveedores/form.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function edit($id){
        if (!isset($_SESSION)) session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST['nombre'], $_POST['ruc'], $_POST['telefono'], $_POST['direccion']);
            header('Location: index.php?action=proveedores'); exit;
        }
        $prov = $this->model->getById($id);
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/proveedores/form.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function delete($id){
        $this->model->delete($id);
        header('Location: index.php?action=proveedores'); exit;
    }
}
