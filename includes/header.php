<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pagina) ?> · BookManager</title>
    <link rel="stylesheet" href="<?= $base ?>assets/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $base ?>assets/dashboard.css">
</head>
<body>
<a class="salto" href="#contenido">Ir al contenido</a>
<div class="aplicacion">
    <nav class="sidebar" aria-label="Navegación principal">
        <a class="marca" href="<?= $base ?>index.php"><i aria-hidden="true"></i>BookManager</a>
        <div class="nav">
            <?php foreach (['Inicio' => 'index.php', 'Títulos' => 'views/titulos/index.php', 'Tiendas' => 'views/tiendas/index.php'] as $nombre => $ruta): ?>
                <a class="nav-link" <?= $seccion === $nombre ? 'aria-current="page"' : '' ?> href="<?= $base . $ruta ?>"><?= $nombre ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <main id="contenido" class="contenido">
        <?php if ($seccion !== 'Inicio'): ?>
            <div class="ruta">
                <a href="<?= $base ?>index.php">Inicio</a><span aria-hidden="true">/</span>
                <?php if ($seccion === $pagina): ?>
                    <?= e($seccion) ?>
                <?php else: ?>
                    <a href="index.php"><?= e($seccion) ?></a><span aria-hidden="true">/</span><?= e($pagina) ?>
                <?php endif; ?>
            </div>
            <header class="cabecera">
                <h1><?= e($pagina) ?></h1>
                <?php if (isset($accion)): ?><a class="btn btn-primary" href="crear.php"><span aria-hidden="true">＋</span> <?= e($accion) ?></a><?php endif; ?>
            </header>
        <?php endif; ?>
        <?php if (!empty($_SESSION['aviso'])): ?>
            <div role="status" class="alert alert-success"><?= e($_SESSION['aviso']) ?></div>
            <?php unset($_SESSION['aviso']); ?>
        <?php endif; ?>
        <?php if (!empty($error)): ?><div role="alert" class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
