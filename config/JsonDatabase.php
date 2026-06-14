<?php

class JsonDatabase
{
    private static string $dbFile;
    private static string $solFile;

    public static function init(): void
    {
        self::$dbFile  = __DIR__ . '/../data/db.json';
        self::$solFile = __DIR__ . '/../data/solicitudes.json';
    }

    // ── RAW READ / WRITE ──────────────────────────────────────────────────

    public static function readDb(): array
    {
        return json_decode(file_get_contents(self::$dbFile), true);
    }

    public static function readSol(): array
    {
        return json_decode(file_get_contents(self::$solFile), true);
    }

    public static function writeSol(array $data): void
    {
        file_put_contents(
            self::$solFile,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    // ── USUARIOS ─────────────────────────────────────────────────────────

    public static function findUser(string $usuario): ?array
    {
        $db = self::readDb();
        foreach ($db['usuarios'] as $u) {
            if ($u['usuario'] === $usuario) return $u;
        }
        return null;
    }

    // ── FLUJOS ───────────────────────────────────────────────────────────

    public static function listarFlujos(): array
    {
        return self::readDb()['flujos'];
    }

    // ── PROCESOS ─────────────────────────────────────────────────────────

    public static function obtenerProceso(string $flujo, string $proceso): ?array
    {
        $db = self::readDb();
        foreach ($db['procesos'] as $p) {
            if ($p['flujo'] === $flujo && $p['proceso'] === $proceso) return $p;
        }
        return null;
    }

    // ── TRANSICIONES ─────────────────────────────────────────────────────

    public static function obtenerTransiciones(string $flujo, string $proceso): array
    {
        $db = self::readDb();
        return array_values(array_filter(
            $db['transiciones'],
            fn($t) => $t['flujo'] === $flujo && $t['proceso_actual'] === $proceso
        ));
    }

    public static function obtenerTransicion(string $flujo, string $proceso, string $accion): ?array
    {
        $db = self::readDb();
        foreach ($db['transiciones'] as $t) {
            if ($t['flujo'] === $flujo && $t['proceso_actual'] === $proceso && $t['accion'] === $accion) {
                return $t;
            }
        }
        return null;
    }

    // ── SOLICITUDES ──────────────────────────────────────────────────────

    private static function nextId(): int
    {
        $sol = self::readSol();
        if (empty($sol['solicitudes'])) return 1;
        return max(array_column($sol['solicitudes'], 'id')) + 1;
    }

    public static function crearSolicitud(string $flujo, string $usuario): int
    {
        $sol = self::readSol();
        $id  = self::nextId();
        $now = date('Y-m-d H:i:s');

        // INSERT INTO solicitudes
        $sol['solicitudes'][] = [
            'id'              => $id,
            'flujo'           => $flujo,
            'usuario_creador' => $usuario,
            'proceso_actual'  => 'P1',
            'fecha_inicio'    => $now,
            'fecha_fin'       => null,
        ];

        // INSERT INTO seguimiento_proceso
        $sol['seguimiento'][] = [
            'id_solicitud' => $id,
            'flujo'        => $flujo,
            'proceso'      => 'P1',
            'usuario'      => $usuario,
            'fecha_inicio' => $now,
            'fecha_fin'    => null,
            'estado'       => 'En proceso',
        ];

        // INSERT INTO historial
        $sol['historial'][] = [
            'id_solicitud'    => $id,
            'proceso_origen'  => null,
            'proceso'         => 'P1',
            'accion'          => 'Creó solicitud',
            'usuario'         => $usuario,
            'fecha'           => $now,
        ];

        self::writeSol($sol);
        return $id;
    }

    public static function obtenerPorId(int $id): ?array
    {
        $sol = self::readSol();
        $db  = self::readDb();

        foreach ($sol['solicitudes'] as $s) {
            if ($s['id'] === $id) {
                // JOIN flujos
                foreach ($db['flujos'] as $f) {
                    if ($f['flujo'] === $s['flujo']) {
                        $s['nombre_flujo'] = $f['nombre'];
                        break;
                    }
                }
                return $s;
            }
        }
        return null;
    }

    public static function listarPorUsuario(string $usuario): array
    {
        $sol = self::readSol();
        $db  = self::readDb();
        $result = [];

        foreach ($sol['solicitudes'] as $s) {
            if ($s['usuario_creador'] !== $usuario) continue;
            $s = self::joinNombres($s, $db);
            $result[] = $s;
        }
        return $result;
    }

    public static function listarPorRol(string $rol): array
    {
        $sol = self::readSol();
        $db  = self::readDb();
        $result = [];

        foreach ($sol['solicitudes'] as $s) {
            if ($s['fecha_fin'] !== null) continue; // ya finalizadas no aparecen
            // Buscar el proceso actual y ver si el rol coincide
            $proceso = self::obtenerProceso($s['flujo'], $s['proceso_actual']);
            if (!$proceso || $proceso['rol'] !== $rol) continue;

            $s = self::joinNombres($s, $db);
            $result[] = $s;
        }
        return $result;
    }

    private static function joinNombres(array $s, array $db): array
    {
        // JOIN flujos → nombre_flujo
        foreach ($db['flujos'] as $f) {
            if ($f['flujo'] === $s['flujo']) {
                $s['nombre_flujo'] = $f['nombre'];
                break;
            }
        }
        // JOIN procesos → nombre_proceso
        foreach ($db['procesos'] as $p) {
            if ($p['flujo'] === $s['flujo'] && $p['proceso'] === $s['proceso_actual']) {
                $s['nombre_proceso'] = $p['nombre'];
                break;
            }
        }
        return $s;
    }

    // ── AVANZAR ──────────────────────────────────────────────────────────

    public static function avanzar(int $idSolicitud, string $accion, string $usuarioSesion, string $rolSesion): bool
    {
        $solicitud = self::obtenerPorId($idSolicitud);
        if (!$solicitud) return false;

        $flujo         = $solicitud['flujo'];
        $procesoActual = $solicitud['proceso_actual'];

        // Verificar rol
        $proceso = self::obtenerProceso($flujo, $procesoActual);
        if (!$proceso || $proceso['rol'] !== $rolSesion) return false;

        // Obtener transición
        $transicion = self::obtenerTransicion($flujo, $procesoActual, $accion);
        if (!$transicion) return false;

        $procesoSiguiente = $transicion['proceso_siguiente'];
        $procesoFinal     = self::obtenerProceso($flujo, $procesoSiguiente);
        $now              = date('Y-m-d H:i:s');
        $esFinal          = ($procesoFinal && $procesoFinal['tipo'] === 'F');

        $sol = self::readSol();

        // UPDATE seguimiento_proceso SET fecha_fin=NOW(), estado='Finalizado' WHERE fecha_fin IS NULL
        foreach ($sol['seguimiento'] as &$seg) {
            if ($seg['id_solicitud'] === $idSolicitud && $seg['fecha_fin'] === null) {
                $seg['fecha_fin'] = $now;
                $seg['estado']    = 'Finalizado';
            }
        }
        unset($seg);

        // UPDATE solicitudes SET proceso_actual=... [, fecha_fin=NOW()]
        foreach ($sol['solicitudes'] as &$s) {
            if ($s['id'] === $idSolicitud) {
                $s['proceso_actual'] = $procesoSiguiente;
                if ($esFinal) $s['fecha_fin'] = $now;
            }
        }
        unset($s);

        // INSERT historial
        $sol['historial'][] = [
            'id_solicitud'   => $idSolicitud,
            'proceso_origen' => $procesoActual,
            'proceso'        => $procesoSiguiente,
            'accion'         => $accion,
            'usuario'        => $usuarioSesion,
            'fecha'          => $now,
        ];

        // INSERT seguimiento siguiente proceso
        $sol['seguimiento'][] = [
            'id_solicitud' => $idSolicitud,
            'flujo'        => $flujo,
            'proceso'      => $procesoSiguiente,
            'usuario'      => $usuarioSesion,
            'fecha_inicio' => $now,
            'fecha_fin'    => $esFinal ? $now : null,
            'estado'       => $esFinal ? 'Finalizado' : 'En proceso',
        ];

        self::writeSol($sol);
        return true;
    }

    // ── HISTORIAL ────────────────────────────────────────────────────────

    public static function obtenerHistorial(int $idSolicitud): array
    {
        $sol = self::readSol();
        $db  = self::readDb();

        $items = array_filter(
            $sol['historial'],
            fn($h) => $h['id_solicitud'] === $idSolicitud
        );

        // JOIN procesos para nombre_proceso y nombre_proceso_origen
        $result = [];
        foreach ($items as $h) {
            foreach ($db['procesos'] as $p) {
                if (isset($h['proceso']) && $p['proceso'] === $h['proceso']) {
                    $solicitud = self::obtenerPorId($idSolicitud);
                    if ($solicitud && $p['flujo'] === $solicitud['flujo']) {
                        $h['nombre_proceso'] = $p['nombre'];
                    }
                }
                if (isset($h['proceso_origen']) && $h['proceso_origen'] && $p['proceso'] === $h['proceso_origen']) {
                    $solicitud = $solicitud ?? self::obtenerPorId($idSolicitud);
                    if ($solicitud && $p['flujo'] === $solicitud['flujo']) {
                        $h['nombre_proceso_origen'] = $p['nombre'];
                    }
                }
            }
            $result[] = $h;
        }
        return $result;
    }

    // ── DATOS_PROCESO ─────────────────────────────────────────────────────

    public static function guardarContenido(int $idSolicitud, string $proceso, string $contenido): void
    {
        $sol = self::readSol();
        $found = false;

        foreach ($sol['datos_proceso'] as &$d) {
            if ($d['id_solicitud'] === $idSolicitud && $d['proceso'] === $proceso) {
                $d['contenido'] = $contenido;
                $found = true;
                break;
            }
        }
        unset($d);

        if (!$found) {
            $sol['datos_proceso'][] = [
                'id_solicitud' => $idSolicitud,
                'proceso'      => $proceso,
                'contenido'    => $contenido,
            ];
        }

        self::writeSol($sol);
    }

    public static function obtenerContenido(int $idSolicitud, string $proceso): ?array
    {
        $sol = self::readSol();
        foreach ($sol['datos_proceso'] as $d) {
            if ($d['id_solicitud'] === $idSolicitud && $d['proceso'] === $proceso) return $d;
        }
        return null;
    }

    public static function obtenerDatosSolicitud(int $idSolicitud): array
    {
        $sol = self::readSol();
        return array_values(array_filter(
            $sol['datos_proceso'],
            fn($d) => $d['id_solicitud'] === $idSolicitud
        ));
    }

    public static function obtenerDatosRevisables(int $idSolicitud): array
    {
        $sol = self::readSol();
        $db  = self::readDb();

        $solicitud = self::obtenerPorId($idSolicitud);
        if (!$solicitud) return [];

        $result = [];
        foreach ($sol['datos_proceso'] as $d) {
            if ($d['id_solicitud'] !== $idSolicitud) continue;
            foreach ($db['procesos'] as $p) {
                if ($p['flujo'] === $solicitud['flujo'] && $p['proceso'] === $d['proceso'] && $p['revisable']) {
                    $d['nombre'] = $p['nombre'];
                    $result[] = $d;
                    break;
                }
            }
        }
        return $result;
    }

    public static function obtenerResultados(int $idSolicitud): array
    {
        $sol = self::readSol();
        $db  = self::readDb();

        $solicitud = self::obtenerPorId($idSolicitud);
        if (!$solicitud) return [];

        $result = [];
        foreach ($sol['datos_proceso'] as $d) {
            if ($d['id_solicitud'] !== $idSolicitud) continue;
            foreach ($db['procesos'] as $p) {
                if ($p['flujo'] === $solicitud['flujo'] && $p['proceso'] === $d['proceso'] && $p['genera_resultado']) {
                    $result[] = $d;
                    break;
                }
            }
        }
        return $result;
    }
}

JsonDatabase::init();
