<?php

session_start();

if (isset($_SESSION['usuario'])) {
    header("Location: index.php?controller=dashboard");
    exit;
}

require_once __DIR__ . '/../models/User.php';

class LoginController
{
    public function index(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

            $usuario  = $_POST['usuario']  ?? '';
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user      = $userModel->login($usuario, $password);

            if ($user) {
                $_SESSION['usuario'] = $user['usuario'];
                $_SESSION['nombre']  = $user['nombre'];
                $_SESSION['rol']     = $user['rol'];

                header("Location: index.php?controller=dashboard");
                exit;
            } else {
                $error = 'Usuario o contraseña incorrectos.';
            }
        }

        require_once __DIR__ . '/../views/LoginView.php';
    }
}
