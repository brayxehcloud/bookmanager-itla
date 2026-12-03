<?php
require __DIR__ . '/../../includes/inicio.php';
$modelo = new Titulo($db);
$base = '../../';
$seccion = 'Títulos';
$pagina = 'Títulos';
$accion = 'Nuevo título';
$registros = $modelo->getAll();
require __DIR__ . '/../../includes/header.php';
?>
<section class="bloque">
    <div class="barra"><h2>Inventario de libros</h2><span><?= count($registros) ?> en total</span></div>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Código</th><th>Título</th><th>Editorial</th><th>Precio</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($registros as $fila): ?>
            <tr>
                <td class="codigo"><?= e($fila['id_titulo']) ?></td>
                <td><?= e($fila['titulo']) ?></td>
                <td><?= e($fila['nombre_pub']) ?></td>
                <td><?= $fila['precio'] === null ? 'Sin definir' : number_format((float)$fila['precio'], 2) ?></td>
                <td class="acciones">
                    <a href="editar.php?id=<?= rawurlencode($fila['id_titulo']) ?>">Editar</a>
                    <a class="borrar" href="eliminar.php?id=<?= rawurlencode($fila['id_titulo']) ?>">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$registros): ?><tr><td colspan="5">Todavía no hay títulos. <a href="crear.php">Nuevo título</a></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
