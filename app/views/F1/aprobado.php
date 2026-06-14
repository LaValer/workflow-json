<h4>Solicitud Aprobada</h4>

<hr>

<h5>Resultado</h5>

<?php if (!empty($resultados)) { ?>

    <?php foreach ($resultados as $resultado) { ?>

        <div class="alert alert-success">

            <?= nl2br(
                $resultado['contenido']
            ) ?>

        </div>

    <?php } ?>

<?php } else { ?>

    <p>

        Solicitud aprobada correctamente

    </p>

<?php } ?>