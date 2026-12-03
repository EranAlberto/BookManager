<?php
require __DIR__ . '/../../includes/bootstrap.php';
$base = '../../'; $active = 'titulos'; $model = new Titulo(db());
$pageTitle = 'Títulos'; $rows = $model->getAll();
require __DIR__ . '/../../includes/header.php';
?>
<div class="page-kicker">Catálogo / Títulos</div><div class="d-flex flex-wrap align-items-center justify-content-between gap-2"><h1 class="page-title">Títulos</h1><a class="btn btn-primary" href="crear.php">+ Nuevo título</a></div><p class="page-desc">Consulta, agrega, modifica o elimina registros de libros.</p>
<section class="panel"><div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-3"><div><h2 class="mb-1">Listado de títulos</h2><span class="small text-muted"><?= count($rows) ?> registros</span></div><div class="search-box"><label for="search" class="visually-hidden">Buscar</label><input id="search" class="form-control" type="search" data-search placeholder="Buscar en el listado..."></div></div>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th scope="col">Código</th><th scope="col">Título</th><th scope="col">Categoría</th><th scope="col">Editorial</th><th scope="col">Precio</th><th scope="col">Publicación</th><th scope="col">Acciones</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr data-record><td><span class="record-id"><?= e($row['id_titulo']) ?></span></td><td><?= e($row['titulo'] ?? "—") ?></td><td><?= e($row['tipo'] ?? "—") ?></td><td><?= e($row['nombre_pub'] ?? "—") ?></td><td><?= $row['precio'] === null ? "—" : e(number_format((float)$row['precio'], 2)) ?></td><td><?= e($row['fecha_pub'] ?? "—") ?></td><td class="actions"><a class="btn btn-sm btn-outline-secondary" href="editar.php?id=<?= rawurlencode($row['id_titulo']) ?>">Editar</a> <a class="btn btn-sm btn-outline-danger" href="eliminar.php?id=<?= rawurlencode($row['id_titulo']) ?>">Eliminar</a></td></tr><?php endforeach; ?>
<tr id="noMatch" <?= $rows ? 'hidden' : '' ?>><td colspan="7" class="empty">No hay registros que mostrar.</td></tr></tbody></table></div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>