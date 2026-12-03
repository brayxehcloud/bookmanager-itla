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
<div class="container-fluid">
    <div class="row">
        <nav class="sidebar col-md-3 col-lg-2 p-0" aria-label="Navegación principal">
            <a class="marca" href="<?= $base ?>index.php"><span class="libro" aria-hidden="true">B</span> BookManager</a>
            <div class="nav flex-md-column">
                <?php foreach (['Inicio' => 'index.php', 'Tiendas' => 'views/tiendas/index.php', 'Títulos' => 'views/titulos/index.php'] as $nombre => $ruta): ?>
                    <a class="nav-link <?= $seccion === $nombre ? 'active' : '' ?>" <?= $seccion === $nombre ? 'aria-current="page"' : '' ?> href="<?= $base . $ruta ?>"><?= $nombre ?></a>
                <?php endforeach; ?>
            </div>
        </nav>
        <main class="col-md-9 ms-sm-auto col-lg-10 contenido">
            <header class="cabecera">
                <div>
                    <div class="ruta">Biblioteca / <?= e($seccion) ?></div>
                    <h1><?= e($pagina) ?></h1>
                </div>
                <?php if (isset($accion)): ?><a class="btn btn-primary" href="crear.php"><?= e($accion) ?></a><?php endif; ?>
            </header>
            <?php if (!empty($_SESSION['aviso'])): ?>
                <div role="status" class="alert alert-success"><?= e($_SESSION['aviso']) ?></div>
                <?php unset($_SESSION['aviso']); ?>
            <?php endif; ?>
            <?php if (!empty($error)): ?><div role="alert" class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
