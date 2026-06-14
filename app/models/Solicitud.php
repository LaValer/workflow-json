<?php

require_once __DIR__ . '/../../config/JsonDatabase.php';

class Solicitud
{
    public function crear(string $flujo, string $usuario): int
    {
        return JsonDatabase::crearSolicitud($flujo, $usuario);
    }

    public function listarFlujos(): array
    {
        return JsonDatabase::listarFlujos();
    }

    public function listarPorUsuario(string $usuario): array
    {
        return JsonDatabase::listarPorUsuario($usuario);
    }

    public function listarPorRol(string $rol): array
    {
        return JsonDatabase::listarPorRol($rol);
    }

    public function obtenerPorId(int $id): ?array
    {
        return JsonDatabase::obtenerPorId($id);
    }

    public function obtenerHistorial(int $id): array
    {
        return JsonDatabase::obtenerHistorial($id);
    }

    public function obtenerTransiciones(string $flujo, string $proceso): array
    {
        return JsonDatabase::obtenerTransiciones($flujo, $proceso);
    }

    public function obtenerProceso(string $flujo, string $proceso): ?array
    {
        return JsonDatabase::obtenerProceso($flujo, $proceso);
    }

    public function guardarContenido(int $idSolicitud, string $proceso, string $contenido): void
    {
        JsonDatabase::guardarContenido($idSolicitud, $proceso, $contenido);
    }

    public function obtenerContenido(int $idSolicitud, string $proceso): ?array
    {
        return JsonDatabase::obtenerContenido($idSolicitud, $proceso);
    }

    public function obtenerDatosSolicitud(int $idSolicitud): array
    {
        return JsonDatabase::obtenerDatosSolicitud($idSolicitud);
    }

    public function obtenerDatosRevisables(int $idSolicitud): array
    {
        return JsonDatabase::obtenerDatosRevisables($idSolicitud);
    }

    public function obtenerResultados(int $idSolicitud): array
    {
        return JsonDatabase::obtenerResultados($idSolicitud);
    }

    public function avanzar(int $idSolicitud, string $accion): bool
    {
        return JsonDatabase::avanzar(
            $idSolicitud,
            $accion,
            $_SESSION['usuario'],
            $_SESSION['rol']
        );
    }
}
