<form method="post" class="bloque formulario">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="id_titulo">Código del título</label>
            <input class="form-control" id="id_titulo" name="id_titulo" type="text" maxlength="6" required <?= $editar ? 'readonly' : '' ?> value="<?= e($datos['id_titulo'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="titulo">Título</label>
            <input class="form-control" id="titulo" name="titulo" type="text" maxlength="60" required value="<?= e($datos['titulo'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="tipo">Género</label>
            <input class="form-control" id="tipo" name="tipo" type="text" maxlength="15" required value="<?= e($datos['tipo'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="id_pub">Editorial</label>
            <select class="form-select" name="id_pub" id="id_pub" required>
                <option value="">Selecciona una editorial</option>
                <?php foreach ($editoriales as $editorial): ?>
                    <option value="<?= e($editorial['id_pub']) ?>" <?= ($datos['id_pub'] ?? '') === $editorial['id_pub'] ? 'selected' : '' ?>><?= e($editorial['nombre_pub']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="precio">Precio</label>
            <input class="form-control" id="precio" name="precio" type="number" min="0" step="0.01" value="<?= e($datos['precio'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="avance">Anticipo</label>
            <input class="form-control" id="avance" name="avance" type="number" min="0" step="0.01" value="<?= e($datos['avance'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="total_ventas">Unidades vendidas</label>
            <input class="form-control" id="total_ventas" name="total_ventas" type="number" min="0" step="1" value="<?= e($datos['total_ventas'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="fecha_pub">Fecha de publicación</label>
            <input class="form-control" id="fecha_pub" name="fecha_pub" type="datetime-local" step="1" required value="<?= str_replace(' ', 'T', e($datos['fecha_pub'] ?? '')) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="contrato">Contrato</label>
            <select class="form-select" name="contrato" id="contrato" required>
                <option value="1" <?= ($datos['contrato'] ?? '1') === '1' ? 'selected' : '' ?>>Vigente</option>
                <option value="0" <?= ($datos['contrato'] ?? '1') === '0' ? 'selected' : '' ?>>Sin contrato</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="notas">Notas</label>
            <textarea class="form-control" rows="2" name="notas" id="notas" maxlength="255"><?= e($datos['notas'] ?? '') ?></textarea>
        </div>
    </div>
    <div class="acciones-form">
        <button class="btn btn-primary" type="submit">Guardar título</button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </div>
</form>
