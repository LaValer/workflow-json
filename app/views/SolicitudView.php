<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>UMSA - Solicitud #<?= $solicitud['id'] ?></title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">UMSA — Trámites Universitarios</span>
        <span class="text-white">
            <?= htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['usuario']) ?>
            <span class="badge bg-light text-primary ms-1"><?= htmlspecialchars($_SESSION['rol']) ?></span>
            &nbsp;|&nbsp;
            <a href="index.php?controller=dashboard" class="text-white">Dashboard</a>
            &nbsp;|&nbsp;
            <a href="index.php?controller=logout" class="text-white">Cerrar sesión</a>
        </span>
    </div>
</nav>

<div class="container">
    <div class="card shadow">
        <div class="card-body">

            <h4>Solicitud #<?= $solicitud['id'] ?></h4>
            <hr>

            <p><strong>Flujo:</strong> <?= $solicitud['flujo'] ?>: <?= htmlspecialchars($solicitud['nombre_flujo'] ?? '') ?></p>
            <p><strong>Proceso actual:</strong> <?= $proceso['proceso'] ?>: <?= htmlspecialchars($proceso['nombre']) ?></p>
            <p><strong>Solicitante:</strong> <?= htmlspecialchars($solicitud['usuario_creador']) ?></p>

            <hr>

            <?php
            // Carga la vista específica del flujo/proceso — idéntico al original:
            // require_once __DIR__ . "/" . $solicitud['flujo'] . "/" . $proceso['vista'] . ".php"
            $vistaPath = __DIR__ . '/' . $solicitud['flujo'] . '/' . $proceso['vista'] . '.php';
            if (file_exists($vistaPath)) {
                require_once $vistaPath;
            } else {
                echo '<div class="alert alert-warning">Vista no encontrada: '
                    . htmlspecialchars($solicitud['flujo'] . '/' . $proceso['vista'] . '.php')
                    . '</div>';
            }
            ?>

            <hr>

            <?php if ($_SESSION['rol'] === $proceso['rol']): ?>
                <?php foreach ($transiciones as $t): ?>
                    <a class="btn btn-primary me-2"
                       href="index.php?controller=solicitud&id=<?= $solicitud['id'] ?>&accion=<?= urlencode($t['accion']) ?>">
                        <?= htmlspecialchars($t['accion']) ?>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning">
                    No tiene permisos para actuar en este proceso
                    (requiere rol <strong><?= htmlspecialchars($proceso['rol']) ?></strong>).
                </div>
            <?php endif; ?>

            <h5 class="mt-4">Historial</h5>

            <?php if (!empty($historial)): ?>
            <table class="table table-bordered table-sm">
                <thead class="table-secondary">
                    <tr>
                        <th>Origen</th>
                        <th>Proceso</th>
                        <th>Acción</th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historial as $item): ?>
                    <tr>
                        <td>
                            <?= $item['proceso_origen'] ?>
                            <?php if ($item['proceso_origen']): ?>
                                : <?= htmlspecialchars($item['nombre_proceso_origen'] ?? '') ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $item['proceso'] ?>: <?= htmlspecialchars($item['nombre_proceso'] ?? '') ?></td>
                        <td><?= htmlspecialchars($item['accion']) ?></td>
                        <td><?= htmlspecialchars($item['usuario']) ?></td>
                        <td><?= $item['fecha'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p class="text-muted">Sin historial.</p>
            <?php endif; ?>

            <a href="index.php?controller=dashboard" class="btn btn-secondary mt-2">Volver</a>

        </div>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
