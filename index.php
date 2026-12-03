<?php
require __DIR__ . '/includes/bootstrap.php';
$base = ''; $pageTitle = 'Inicio'; $active = 'inicio';
$store = new Tienda(db()); $book = new Titulo(db());
$totalStores = $store->count(); $totalBooks = $book->count(); $totalPublishers = count($book->getEditoriales());
require __DIR__ . '/includes/header.php';
?>
<div class="page-kicker">Panel de administración</div><h1 class="page-title">Inicio</h1><p class="page-desc">Consulta el estado general de la librería y administra sus registros.</p>
<div class="row g-3 mb-4">
<?php foreach ([['Tiendas registradas',$totalStores,'views/tiendas/index.php','Ver tiendas'],['Títulos disponibles',$totalBooks,'views/titulos/index.php','Ver títulos'],['Editoriales registradas',$totalPublishers,'views/titulos/crear.php','Registrar un libro']] as $stat): ?>
<div class="col-md-4"><section class="stat-card"><div class="stat-label"><?= e($stat[0]) ?></div><div class="stat-number"><?= e($stat[1]) ?></div><a href="<?= e($stat[2]) ?>" class="text-decoration-none small"><?= e($stat[3]) ?> →</a></section></div><?php endforeach; ?></div>
<section class="welcome mb-4"><h2>Bienvenido a BookManager</h2><p class="mb-3">Desde este panel puedes registrar las tiendas de distribución, organizar los libros del catálogo y consultar sus editoriales.</p><div class="d-flex gap-2 flex-wrap"><a class="btn btn-primary" href="views/tiendas/crear.php">+ Nueva tienda</a><a class="btn btn-outline-secondary" href="views/titulos/crear.php">+ Nuevo título</a></div></section>
<div class="row g-3"><div class="col-md-6"><section class="panel p-4 h-100"><h2>Gestión de tiendas</h2><p class="text-muted">Administra los datos de ubicación y los términos de pago de cada tienda.</p><a href="views/tiendas/index.php" class="btn btn-sm btn-outline-secondary">Abrir módulo</a></section></div><div class="col-md-6"><section class="panel p-4 h-100"><h2>Gestión de títulos</h2><p class="text-muted">Organiza el catálogo con sus precios, categorías, fechas y editoriales.</p><a href="views/titulos/index.php" class="btn btn-sm btn-outline-secondary">Abrir módulo</a></section></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
