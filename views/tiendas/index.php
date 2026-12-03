<?php
require __DIR__ . '/../../includes/bootstrap.php';
$base = '../../'; $active = 'tiendas'; $model = new Tienda(db());
$pageTitle = 'Tiendas'; $rows = $model->getAll();
require __DIR__ . '/../../includes/header.php';
?>
<div class="page-kicker">Catálogo / Tiendas</div><div class="d-flex flex-wrap align-items-center justify-content-between gap-2"><h1 class="page-title">Tiendas</h1><a class="btn btn-primary" href="crear.php">+ Nueva tienda</a></div><p class="page-desc">Consulta, agrega, modifica o elimina registros de tiendas.</p>
<section class="panel"><div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-3"><div><h2 class="mb-1">Listado de tiendas</h2><span class="small text-muted"><?= count($rows) ?> registros</span></div><div class="search-box"><label for="search" class="visually-hidden">Buscar</label><input id="search" class="form-control" type="search" data-search placeholder="Buscar en el listado..."></div></div>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th scope="col">Código</th><th scope="col">Nombre</th><th scope="col">Dirección</th><th scope="col">Ciudad</th><th scope="col">País</th><th scope="col">Pago</th><th scope="col">Acciones</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr data-record><td><span class="record-id"><?= e($row['id_tienda']) ?></span></td><td><?= e($row['nombre_tienda'] ?? "—") ?></td><td><?= e($row['direcc_tienda'] ?? "—") ?></td><td><?= e($row['ciudad'] ?? "—") ?></td><td><?= e($row['pais'] ?? "—") ?></td><td><?= e($row['terminos'] ?? "—") ?></td><td class="actions"><a class="btn btn-sm btn-outline-secondary" href="editar.php?id=<?= rawurlencode($row['id_tienda']) ?>">Editar</a> <a class="btn btn-sm btn-outline-danger" href="eliminar.php?id=<?= rawurlencode($row['id_tienda']) ?>">Eliminar</a></td></tr><?php endforeach; ?>
<tr id="noMatch" <?= $rows ? 'hidden' : '' ?>><td colspan="7" class="empty">No hay registros que mostrar.</td></tr></tbody></table></div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>