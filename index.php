<?php
session_start();

// Autoload simple
spl_autoload_register(function ($class) {
    $paths = [__DIR__ . '/Controller/' . $class . '.php', __DIR__ . '/Model/' . $class . '.php'];
    foreach ($paths as $p) if (file_exists($p)) { require_once $p; return; }
});

$action = $_GET['action'] ?? 'home';

switch ($action) {
    // Auth
    case 'login':
        $c = new AuthController(); $c->login(); break;
    case 'logout':
        $c = new AuthController(); $c->logout(); break;

    // Dashboard / Home
    case 'home':
        if (!isset($_SESSION['user'])) { header('Location: index.php?action=login'); exit; }
        require __DIR__ . '/Views/header.php';
        require __DIR__ . '/Views/dashboard.php';
        require __DIR__ . '/Views/footer.php';
    break;

    // Productos
    case 'productos':
        $c = new ProductoController(); $c->index(); break;
    case 'producto_create':
        $c = new ProductoController(); $c->create(); break;
    case 'producto_edit':
        $c = new ProductoController(); $c->edit((int)($_GET['id']??0)); break;
    case 'producto_delete':
        $c = new ProductoController(); $c->delete((int)($_GET['id']??0)); break;

    // Categorias
    case 'categorias':
        $c = new CategoriaController(); $c->index(); break;
    case 'categoria_create':
        $c = new CategoriaController(); $c->create(); break;
    case 'categoria_edit':
        $c = new CategoriaController(); $c->edit((int)($_GET['id']??0)); break;
    case 'categoria_delete':
        $c = new CategoriaController(); $c->delete((int)($_GET['id']??0)); break;

    // Proveedores
    case 'proveedores':
        $c = new ProveedorController(); $c->index(); break;
    case 'proveedor_create':
        $c = new ProveedorController(); $c->create(); break;
    case 'proveedor_edit':
        $c = new ProveedorController(); $c->edit((int)($_GET['id']??0)); break;
    case 'proveedor_delete':
        $c = new ProveedorController(); $c->delete((int)($_GET['id']??0)); break;

    // Movimientos
    case 'movimientos':
        $c = new MovimientoController(); $c->index(); break;
    case 'movimiento_entrada':
        $c = new MovimientoController(); $c->entrada(); break;
    case 'movimiento_salida':
        $c = new MovimientoController(); $c->salida(); break;

    default:
        header('Location: index.php?action=home'); exit;
}
