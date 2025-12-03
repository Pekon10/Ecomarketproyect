<?php
require_once __DIR__ . '/../Model/UsuarioModel.php';

class AuthController {
    private $model;
    public function __construct(){ $this->model = new UsuarioModel(); }

    public function login() {
        if (!isset($_SESSION)) session_start();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->model->getByUsername($_POST['usuario']);
            if ($user) {
                $pass = $_POST['password'];
                // Acepta texto plano (cuando DB tiene 'admin123') o hash con password_verify
                if ($pass === $user['password'] || password_verify($pass, $user['password'])) {
                    $_SESSION['user'] = $user;
                    header('Location: index.php?action=home'); exit;
                }
            }
            $error = "Usuario o contraseña incorrecta.";
        }
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function logout() {
        if (!isset($_SESSION)) session_start();
        session_destroy();
        header('Location: index.php?action=login'); exit;
    }
}
