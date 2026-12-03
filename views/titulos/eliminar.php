<?php
require __DIR__ . '/../../includes/inicio.php';
$modelo = new Titulo($db);
$base = '../../';
$seccion = 'Títulos';
$pagina = 'Eliminar título';
$registro = registroActual($modelo);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarToken();
    try {
        $modelo->delete($registro['id_titulo']);
        volverAlListado('Título eliminado.');
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') {
            throw $e;
        }
        $error = 'Hay registros relacionados que impiden eliminar el título.';
    }
}
require __DIR__ . '/../../includes/header.php';
?>
<section class="bloque formulario">
    <h2><?= e($registro['titulo']) ?></h2>
    <p class="codigo mt-2"><?= e($registro['id_titulo']) ?></p>
    <p>¿Quieres eliminar este título del catálogo?</p>
    <form method="post" class="acciones-form">
        <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
        <button class="btn btn-danger" type="submit">Sí, eliminar</button>
        <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
    </form>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
