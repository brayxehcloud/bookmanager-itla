<form method="post" class="bloque formulario">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="id_tienda">Código de tienda</label>
            <input class="form-control" id="id_tienda" name="id_tienda" type="text" maxlength="4" required <?= $editar ? 'readonly' : '' ?> value="<?= e($datos['id_tienda'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="nombre_tienda">Nombre</label>
            <input class="form-control" id="nombre_tienda" name="nombre_tienda" type="text" maxlength="40" required value="<?= e($datos['nombre_tienda'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="direcc_tienda">Dirección</label>
            <input class="form-control" id="direcc_tienda" name="direcc_tienda" type="text" maxlength="40" required value="<?= e($datos['direcc_tienda'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="ciudad">Ciudad</label>
            <input class="form-control" id="ciudad" name="ciudad" type="text" maxlength="15" required value="<?= e($datos['ciudad'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="estado">Provincia o estado (sigla)</label>
            <input class="form-control" id="estado" name="estado" type="text" maxlength="2" required value="<?= e($datos['estado'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="pais">País (sigla)</label>
            <input class="form-control" id="pais" name="pais" type="text" maxlength="3" required value="<?= e($datos['pais'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="cod_postal">Código postal</label>
            <input class="form-control" id="cod_postal" name="cod_postal" type="text" maxlength="5" required value="<?= e($datos['cod_postal'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="terminos">Condición de pago</label>
            <input class="form-control" id="terminos" name="terminos" type="text" maxlength="6" required value="<?= e($datos['terminos'] ?? '') ?>">
        </div>
    </div>
    <div class="acciones-form">
        <button class="btn btn-primary" type="submit">Guardar tienda</button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </div>
</form>
