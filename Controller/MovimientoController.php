<?php
require_once __DIR__ . '/../Model/MovimientoModel.php';
require_once __DIR__ . '/../Model/ProductoModel.php';

class MovimientoController {
    private $model;
    private $productoModel;

    public function __construct(){
        $this->model = new MovimientoModel();
        $this->productoModel = new ProductoModel();
    }

    public function index(){
        if (!isset($_SESSION)) session_start();
        if (!isset($_SESSION['user'])) header('Location: index.php?action=login');
        $movs = $this->model->getAll();
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/movimientos/listar.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function entrada(){
        if (!isset($_SESSION)) session_start();
        if (!isset($_SESSION['user'])) header('Location: index.php?action=login');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create((int)$_POST['id_producto'],'entrada',(int)$_POST['cantidad'],$_POST['motivo'], $_SESSION['user']['id_usuario'] ?? null);
            header('Location: index.php?action=movimientos'); exit;
        }
        $productos = $this->productoModel->getAll();
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/movimientos/entrada.php';
        require __DIR__ . '/../Views/footer.php';
    }

    public function salida(){
        if (!isset($_SESSION)) session_start();
        if (!isset($_SESSION['user'])) header('Location: index.php?action=login');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create((int)$_POST['id_producto'],'salida',(int)$_POST['cantidad'],$_POST['motivo'], $_SESSION['user']['id_usuario'] ?? null);
            header('Location: index.php?action=movimientos'); exit;
        }
        $productos = $this->productoModel->getAll();
        require __DIR__ . '/../Views/header.php';
        require __DIR__ . '/../Views/movimientos/salida.php';
        require __DIR__ . '/../Views/footer.php';
    }
}
