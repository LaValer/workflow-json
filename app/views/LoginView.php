<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>UMSA - Iniciar Sesión</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">

                    <h3 class="text-center mb-1">UMSA</h3>
                    <p class="text-center text-muted mb-4">Sistema de Trámites Universitarios</p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" name="usuario" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                    </form>

                    <hr>
                    <small class="text-muted">
                        <strong>Usuarios de prueba</strong> (contraseña: <code>password</code>)<br>
                        est001 / est002 · asesor01 · kardex01
                    </small>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
