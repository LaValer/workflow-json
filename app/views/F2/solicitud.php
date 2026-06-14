<div class="alert alert-info">
    <h5>Emisión de Certificado de Notas</h5>
    <p>Este trámite permite solicitar:</p>
    <ul>
        <li>Certificado de notas semestral</li>
        <li>Certificado de notas total de carrera</li>
        <li>Certificado de aprobación de materias</li>
    </ul>
    <p><strong>Requisitos:</strong></p>
    <ul>
        <li>Tener comprobante de pago de arancel</li>
        <li>No tener materias pendientes de regularizar</li>
        <li>Indicar el destino del certificado</li>
    </ul>
    <strong>Nota:</strong> En pasos posteriores deberá presentar el comprobante de pago al asesor.
</div>

<form method="POST">
    <label class="form-label">Datos de la solicitud</label>
    <textarea
        name="contenido"
        class="form-control"
        rows="5"
        placeholder="Tipo: Certificado de notas semestral&#10;Carrera: Informática&#10;Gestión: 2025-I&#10;Destino: Beca / Empleo / Trámite bancario&#10;Nro. comprobante de pago: REC-2025-XXXX"
    ><?= isset($contenido['contenido']) ? htmlspecialchars($contenido['contenido']) : '' ?></textarea>
    <button class="btn btn-primary mt-3">Guardar</button>
</form>
