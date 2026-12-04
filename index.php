<?php
try {
    require __DIR__ . '/includes/inicio.php';
    $tiendas = (new Tienda($db))->getAll();
    $modelo = new Titulo($db);
    $titulos = $modelo->getAll();
    $editoriales = $modelo->getEditoriales();
} catch (PDOException $fallo) {
    error_log($fallo->getMessage());
    $error = 'El inventario está temporalmente fuera de servicio. Vuelve a intentarlo en unos minutos.';
    header('Cache-Control: no-store');
    http_response_code(503);
}
$base = '';
$seccion = 'Inicio';
$pagina = 'Panel de biblioteca';
require __DIR__ . '/includes/header.php';
?>
<header class="portada">
    <div class="portada-texto">
        <h1>La biblioteca<span aria-hidden="true">.</span></h1>
        <?php if (isset($error)): ?>
            <a class="enlace-portada" href="index.php">Volver a intentar <span aria-hidden="true">→</span></a>
        <?php else: ?>
            <a class="enlace-portada" href="views/titulos/index.php">Explorar el catálogo <span aria-hidden="true">→</span></a>
        <?php endif; ?>
    </div>
    <img class="estante" src="assets/estante.jpg" alt="">
</header>
<?php if (!isset($error)): ?>
<dl class="resumen" aria-label="Resumen del inventario">
    <div><dt>Títulos</dt><dd><?= count($titulos) ?></dd></div>
    <div><dt>Tiendas</dt><dd><?= count($tiendas) ?></dd></div>
    <div><dt>Editoriales</dt><dd><?= count($editoriales) ?></dd></div>
</dl>
<div class="columnas">
    <section>
        <div class="barra"><h2>Catálogo</h2><a href="views/titulos/index.php">Ver títulos <span aria-hidden="true">→</span></a></div>
        <ul class="indice indice-libros">
            <?php foreach (array_slice($titulos, 0, 5) as $libro): ?>
                <li><a href="views/titulos/editar.php?id=<?= rawurlencode($libro['id_titulo']) ?>">
                    <span><strong><?= e($libro['titulo']) ?></strong><small><?= e($libro['nombre_pub']) ?></small></span>
                    <span class="codigo"><?= e($libro['id_titulo']) ?></span>
                </a></li>
            <?php endforeach; ?>
            <?php if (!$titulos): ?><li>Aún no hay títulos. <a href="views/titulos/crear.php">Registrar título</a></li><?php endif; ?>
        </ul>
    </section>
    <section>
        <div class="barra"><h2>Tiendas</h2><a href="views/tiendas/index.php">Ver todas <span aria-hidden="true">→</span></a></div>
        <ul class="indice">
            <?php foreach (array_slice($tiendas, 0, 5) as $tienda): ?>
                <li><a href="views/tiendas/editar.php?id=<?= rawurlencode($tienda['id_tienda']) ?>">
                    <span><strong><?= e($tienda['nombre_tienda']) ?></strong><small><?= e($tienda['ciudad']) ?>, <?= e($tienda['estado']) ?></small></span>
                </a></li>
            <?php endforeach; ?>
            <?php if (!$tiendas): ?><li>Aún no hay tiendas. <a href="views/tiendas/crear.php">Registrar tienda</a></li><?php endif; ?>
        </ul>
    </section>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
