<div class="alert alert-info">
    <h5>Inscripción de Materias</h5>
    <p>Completa el formulario indicando las materias que deseas inscribir este semestre.</p>
    <ul>
        <li>Selecciona tu carrera y semestre</li>
        <li>Marca las materias a inscribir</li>
        <li>Indica si tienes alguna observación especial</li>
    </ul>
</div>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Carrera</label>
        <select name="contenido" class="form-control" required>
            <option value="">-- Selecciona tu carrera --</option>
            <option>Informática</option>
            <option>Derecho</option>
            <option>Medicina</option>
            <option>Economía</option>
            <option>Ingeniería Civil</option>
        </select>
    </div>
    <p class="text-muted"><em>Luego de guardar, indica las materias y observaciones en el campo de texto:</em></p>
    <label class="form-label">Materias solicitadas y observaciones</label>
    <textarea
        name="contenido"
        class="form-control"
        rows="5"
        placeholder="Ej: Semestre 3 — MAT201 Matemáticas II, PRG201 Programación II, BDD101 Bases de Datos. Sin observaciones especiales."
    ><?= isset($contenido['contenido']) ? htmlspecialchars($contenido['contenido']) : '' ?></textarea>
    <button class="btn btn-primary mt-3">Guardar</button>
</form>
