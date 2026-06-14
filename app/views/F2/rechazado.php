<h5>Solicitud Rechazada</h5>
<hr>

<h5>Motivo del rechazo</h5>

<?php if (!empty($resultados)): ?>
    <?php foreach ($resultados as $resultado): ?>
    <div class="alert alert-danger">
        <?= nl2br(htmlspecialchars($resultado['contenido'])) ?>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="alert alert-danger">
        Su solicitud fue rechazada. Comuníquese con el asesor para más información.
    </div>
<?php endif; ?>
