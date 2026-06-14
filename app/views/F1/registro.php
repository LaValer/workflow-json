<h5>Registro en Kardex</h5>

<hr>

<h6>Información enviada por el estudiante</h6>

<?php if (!empty($datosRevisables)): ?>
    <?php foreach ($datosRevisables as $dato): ?>
    <div class="card mb-3">
        <div class="card-body">
            <strong><?= $dato['proceso'] ?>: <?= htmlspecialchars($dato['nombre']) ?></strong>
            <hr>
            <?= nl2br(htmlspecialchars($dato['contenido'])) ?>
        </div>
    </div>
    <?php endforeach; ?>
<?php elseif (!empty($datosSolicitud)): ?>
    <?php foreach ($datosSolicitud as $dato): ?>
    <div class="card mb-2">
        <div class="card-body">
            <strong>Proceso <?= $dato['proceso'] ?>:</strong><br>
            <?= nl2br(htmlspecialchars($dato['contenido'])) ?>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="text-muted">Sin datos previos registrados.</p>
<?php endif; ?>

<hr>

<form method="POST">
    <label class="form-label">Número de registro kardex y confirmación</label>
    <textarea
        name="contenido"
        class="form-control"
        rows="4"
        placeholder="Nro. Registro: KDX-2025-XXXX — Materias registradas: ... — Semestre: 2025-I — Confirmado."
    ><?= isset($contenido['contenido']) ? htmlspecialchars($contenido['contenido']) : '' ?></textarea>
    <button class="btn btn-primary mt-3">Guardar registro</button>
</form>
