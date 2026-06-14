<h5>Verificación de Requisitos</h5>
<hr>

<h6>Información enviada por el estudiante</h6>

<?php if (!empty($datosSolicitud)): ?>
    <?php foreach ($datosSolicitud as $dato): ?>
    <div class="card mb-2">
        <div class="card-body">
            <strong>Proceso <?= htmlspecialchars($dato['proceso']) ?>:</strong><br>
            <?= nl2br(htmlspecialchars($dato['contenido'])) ?>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="text-muted">Sin datos previos.</p>
<?php endif; ?>

<hr>
<h6>Lista de verificación del asesor</h6>
<div class="form-check mb-1"><input class="form-check-input" type="checkbox"><label class="form-check-label">Identidad del estudiante verificada</label></div>
<div class="form-check mb-1"><input class="form-check-input" type="checkbox"><label class="form-check-label">Pago de arancel confirmado en sistema</label></div>
<div class="form-check mb-1"><input class="form-check-input" type="checkbox"><label class="form-check-label">Sin materias pendientes de regularizar</label></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox"><label class="form-check-label">Expediente completo</label></div>

<form method="POST">
    <label class="form-label">Observaciones del asesor</label>
    <textarea
        name="contenido"
        class="form-control"
        rows="4"
        placeholder="Indica el resultado de la verificación y motivo de aprobación o rechazo..."
    ><?= isset($contenido['contenido']) ? htmlspecialchars($contenido['contenido']) : '' ?></textarea>
    <button class="btn btn-primary mt-3">Guardar</button>
</form>
