<?php

session_start();

require_once __DIR__ . '/../models/Solicitud.php';

class SolicitudController
{
    public function index(): void
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php");
            exit;
        }

        if (isset($_GET['accion'])) {
            $this->avanzar();
        } elseif (isset($_GET['id'])) {
            $this->ver();
        } else {
            $this->crear();
        }
    }

    public function crear(): void
    {
        $flujo = $_GET['flujo'] ?? '';

        if (!$flujo) {
            header("Location: index.php?controller=dashboard");
            exit;
        }

        $solicitudModel = new Solicitud();
        $solicitudModel->crear($flujo, $_SESSION['usuario']);

        header("Location: index.php?controller=dashboard");
        exit;
    }

    public function ver(): void
    {
        $id = (int)($_GET['id'] ?? 0);

        $solicitudModel = new Solicitud();

        $solicitud   = $solicitudModel->obtenerPorId($id);

        if (!$solicitud) {
            echo "Solicitud no encontrada.";
            return;
        }

        $historial    = $solicitudModel->obtenerHistorial($id);

        $transiciones = $solicitudModel->obtenerTransiciones(
            $solicitud['flujo'],
            $solicitud['proceso_actual']
        );

        $proceso = $solicitudModel->obtenerProceso(
            $solicitud['flujo'],
            $solicitud['proceso_actual']
        );

        $contenido = $solicitudModel->obtenerContenido(
            $solicitud['id'],
            $solicitud['proceso_actual']
        );

        $datosSolicitud = $solicitudModel->obtenerDatosSolicitud($solicitud['id']);

        $datosRevisables = $solicitudModel->obtenerDatosRevisables($solicitud['id']);

        $resultados = $solicitudModel->obtenerResultados($solicitud['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $solicitudModel->guardarContenido(
                $solicitud['id'],
                $solicitud['proceso_actual'],
                $_POST['contenido'] ?? ''
            );

            header("Location: index.php?controller=solicitud&id=" . $solicitud['id']);
            exit;
        }

        require_once __DIR__ . '/../views/SolicitudView.php';
    }

    public function avanzar(): void
    {
        $id     = (int)($_GET['id']    ?? 0);
        $accion = $_GET['accion'] ?? '';

        $solicitudModel = new Solicitud();
        $solicitudModel->avanzar($id, $accion);

        header("Location: index.php?controller=solicitud&id=" . $id);
        exit;
    }
}
