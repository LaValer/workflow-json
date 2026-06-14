<h5>Emisión del Certificado</h5>
<hr>

<h6>Datos aprobados por el asesor</h6>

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

<form method="POST">
    <label class="form-label">Datos del certificado emitido</label>
    <textarea
        name="contenido"
        class="form-control"
        rows="5"
        placeholder="Nro. Certificado: CERT-2025-XXXX&#10;Fecha de emisión: <?= date('Y-m-d') ?>&#10;Responsable: Of. Juan Condori&#10;Estado: Impreso, firmado y sellado correctamente."
    ><?= isset($contenido['contenido']) ? htmlspecialchars($contenido['contenido']) : '' ?></textarea>
    <button class="btn btn-primary mt-3">Guardar emisión</button>
</form>
