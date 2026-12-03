<?php
require __DIR__ . '/../../includes/inicio.php';
$modelo = new Tienda($db);
$base = '../../';
$seccion = 'Tiendas';
$pagina = 'Eliminar tienda';
$registro = registroActual($modelo);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarToken();
    try {
        $modelo->delete($registro['id_tienda']);
        volverAlListado('Tienda eliminada.');
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') {
            throw $e;
        }
        $error = 'Hay registros relacionados que impiden eliminar la tienda.';
    }
}
require __DIR__ . '/../../includes/header.php';
?>
<section class="bloque formulario">
    <h2><?= e($registro['nombre_tienda']) ?></h2>
    <p class="codigo mt-2"><?= e($registro['id_tienda']) ?></p>
    <p>¿Quieres eliminar esta tienda del directorio?</p>
    <form method="post" class="acciones-form">
        <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
        <button class="btn btn-danger" type="submit">Sí, eliminar</button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </form>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
