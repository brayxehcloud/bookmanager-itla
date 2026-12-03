<?php
require __DIR__ . '/../../includes/inicio.php';
$modelo = new Tienda($db);
$base = '../../';
$seccion = 'Tiendas';
$pagina = 'Tiendas';
$accion = 'Nueva tienda';
$registros = $modelo->getAll();
require __DIR__ . '/../../includes/header.php';
?>
<section class="bloque">
    <div class="barra"><h2>Directorio de tiendas</h2><span><?= count($registros) ?> en total</span></div>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Código</th><th>Tienda</th><th>Ciudad</th><th>País</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($registros as $fila): ?>
            <tr>
                <td class="codigo"><?= e($fila['id_tienda']) ?></td>
                <td><?= e($fila['nombre_tienda']) ?></td>
                <td><?= e($fila['ciudad']) ?></td>
                <td><?= e($fila['pais']) ?></td>
                <td class="acciones">
                    <a href="editar.php?id=<?= rawurlencode($fila['id_tienda']) ?>">Editar</a>
                    <a class="borrar" href="eliminar.php?id=<?= rawurlencode($fila['id_tienda']) ?>">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$registros): ?><tr><td colspan="5">Todavía no hay tiendas. <a href="crear.php">Nueva tienda</a></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
