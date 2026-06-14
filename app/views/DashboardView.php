<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>UMSA - Dashboard</title>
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
            <a href="index.php?controller=logout" class="text-white">Cerrar sesión</a>
        </span>
    </div>
</nav>

<div class="container">
    <div class="card shadow">
        <div class="card-body">

            <?php if ($_SESSION['rol'] === 'alumno'): ?>
            <h5 class="mb-3">Iniciar nuevo trámite</h5>
            <form action="index.php" method="GET" class="mb-4">
                <input type="hidden" name="controller" value="solicitud">
                <div class="row g-2 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label">Selecciona el trámite</label>
                        <select name="flujo" class="form-select" required>
                            <?php foreach ($flujos as $f): ?>
                            <option value="<?= $f['flujo'] ?>">
                                <?= $f['flujo'] ?>: <?= htmlspecialchars($f['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary">Nueva Solicitud</button>
                    </div>
                </div>
            </form>
            <?php endif; ?>

            <h5>
                <?= $_SESSION['rol'] === 'alumno' ? 'Mis solicitudes' : 'Bandeja — Pendientes de mi rol' ?>
            </h5>

            <?php if (empty($solicitudes)): ?>
                <p class="text-muted">No hay solicitudes para mostrar.</p>
            <?php else: ?>
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Flujo</th>
                        <?php if ($_SESSION['rol'] !== 'alumno'): ?>
                        <th>Solicitante</th>
                        <?php endif; ?>
                        <th>Etapa actual</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($solicitudes as $s): ?>
                    <tr>
                        <td><?= $s['id'] ?></td>
                        <td><?= $s['flujo'] ?>: <?= htmlspecialchars($s['nombre_flujo'] ?? '') ?></td>
                        <?php if ($_SESSION['rol'] !== 'alumno'): ?>
                        <td><?= htmlspecialchars($s['usuario_creador']) ?></td>
                        <?php endif; ?>
                        <td><?= $s['proceso_actual'] ?>: <?= htmlspecialchars($s['nombre_proceso'] ?? '') ?></td>
                        <td><?= $s['fecha_inicio'] ?></td>
                        <td><?= $s['fecha_fin'] ?? '-' ?></td>
                        <td>
                            <?php if ($s['fecha_fin']): ?>
                                <span class="badge bg-success">Finalizado</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">En proceso</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="index.php?controller=solicitud&id=<?= $s['id'] ?>"
                               class="btn btn-sm btn-primary">Abrir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
