<h5>Certificado Entregado</h5>
<hr>

<h5>Resultado</h5>

<?php if (!empty($resultados)): ?>
    <?php foreach ($resultados as $resultado): ?>
    <div class="alert alert-success">
        <?= nl2br(htmlspecialchars($resultado['contenido'])) ?>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="alert alert-success">
        Su certificado de notas ha sido emitido y entregado correctamente.
    </div>
<?php endif; ?>
