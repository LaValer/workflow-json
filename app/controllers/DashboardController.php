<?php

session_start();

class DashboardController
{
    public function index(): void
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php");
            exit;
        }

        require_once __DIR__ . '/../models/Solicitud.php';

        $solicitudModel = new Solicitud();
        $flujos         = $solicitudModel->listarFlujos();

        if ($_SESSION['rol'] === 'alumno') {
            $solicitudes = $solicitudModel->listarPorUsuario($_SESSION['usuario']);
        } else {
            $solicitudes = $solicitudModel->listarPorRol($_SESSION['rol']);
        }

        if (!isset($solicitudes)) $solicitudes = [];

        require_once __DIR__ . '/../views/DashboardView.php';
    }
}
