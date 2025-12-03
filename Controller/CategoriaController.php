<?php
require_once __DIR__ . '/../Model/CategoriaModel.php';

class CategoriaController {
    private $model;
    public function __construct(){ $this->model = new CategoriaModel(); }

    public function index(){
        if (!isset($_SESSION)) session_start();
        if (!isset($_SESSION['user'])) header('Location: index.php?action=login');
        $cats = $this->model->getAll();
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/categorias/listar.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function create(){
        if (!isset($_SESSION)) session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST['nombre'], $_POST['descripcion']);
            header('Location: index.php?action=categorias'); exit;
        }
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/categorias/form.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function edit($id){
        if (!isset($_SESSION)) session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST['nombre'], $_POST['descripcion']);
            header('Location: index.php?action=categorias'); exit;
        }
        $categoria = $this->model->getById($id);
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/categorias/form.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function delete($id){
        $this->model->delete($id);
        header('Location: index.php?action=categorias'); exit;
    }
}
