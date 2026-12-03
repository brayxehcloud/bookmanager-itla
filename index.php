<?php
require __DIR__ . '/includes/inicio.php';
$tiendas = (new Tienda($db))->getAll();
$modelo = new Titulo($db);
$titulos = $modelo->getAll();
$editoriales = $modelo->getEditoriales();
$base = '';
$seccion = 'Inicio';
$pagina = 'Panel de biblioteca';
require __DIR__ . '/includes/header.php';
?>
<div class="row g-3 mb-4">
    <div class="col-sm-4"><a class="ficha" href="views/titulos/index.php">Títulos en catálogo <span class="cantidad"><?= count($titulos) ?></span></a></div>
    <div class="col-sm-4"><a class="ficha" href="views/tiendas/index.php">Tiendas registradas <span class="cantidad"><?= count($tiendas) ?></span></a></div>
    <div class="col-sm-4"><div class="ficha">Editoriales <span class="cantidad"><?= count($editoriales) ?></span></div></div>
</div>
<section class="bloque">
    <div class="barra"><h2>Catálogo de títulos</h2><a href="views/titulos/index.php">Ver todos</a></div>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Código</th><th>Título</th><th>Editorial</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($titulos, 0, 5) as $libro): ?>
            <tr><td class="codigo"><?= e($libro['id_titulo']) ?></td><td><?= e($libro['titulo']) ?></td><td><?= e($libro['nombre_pub']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$titulos): ?><tr><td colspan="3">Todavía no hay títulos registrados.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
