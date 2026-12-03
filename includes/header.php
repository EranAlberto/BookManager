<?php
$base = $base ?? '';
$pageTitle = $pageTitle ?? 'Inicio';
$active = $active ?? 'inicio';
$flash = takeFlash();
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="author" content="<?= e(APP_AUTHOR) ?>"><title><?= e($pageTitle) ?> | BookManager</title>
<link rel="stylesheet" href="<?= $base ?>assets/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin@7.0.7/dist/css/styles.css">
<link rel="stylesheet" href="<?= $base ?>assets/css/app.css"></head>
<body class="sb-nav-fixed"><nav class="sb-topnav navbar navbar-expand navbar-dark"><a class="navbar-brand ps-3" href="<?= $base ?>index.php"><span class="brand-icon">B</span> BookManager</a>
<button class="btn btn-link btn-sm order-1 order-lg-0 me-3 text-light" id="sidebarToggle" type="button" aria-label="Alternar menú" aria-controls="layoutSidenav_nav">☰</button><span class="ms-auto me-4 top-label">Gestión de librería</span></nav>
<div id="layoutSidenav"><div id="layoutSidenav_nav"><nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion"><div class="sb-sidenav-menu"><div class="nav"><div class="sb-sidenav-menu-heading">GENERAL</div>
<?php foreach (['inicio'=>['index.php','Inicio','⌂'],'tiendas'=>['views/tiendas/index.php','Tiendas','▦'],'titulos'=>['views/titulos/index.php','Títulos','▤']] as $key=>$item): ?>
<a class="nav-link <?= $active === $key ? 'active' : '' ?>" <?= $active === $key ? 'aria-current="page"' : '' ?> href="<?= $base . $item[0] ?>"><span class="nav-symbol" aria-hidden="true"><?= e($item[2]) ?></span><?= e($item[1]) ?></a>
<?php endforeach; ?></div></div><div class="sb-sidenav-footer"><div class="small">Proyecto individual</div><?= e(APP_AUTHOR) ?></div></nav></div>
<div id="layoutSidenav_content"><main><div class="container-fluid px-4 py-4 content-wrap">
<?php if ($flash): ?><div class="alert alert-success" role="status"><?= e($flash) ?></div><?php endif; ?>
