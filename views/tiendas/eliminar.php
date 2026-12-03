<?php
require __DIR__ . '/../../includes/bootstrap.php';
$base = '../../'; $active = 'tiendas'; $model = new Tienda(db());
$pageTitle = 'Eliminar tienda'; $id = requestedId(); $data = recordOr404($model, $id); $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    try { $model->delete($id); flash('Registro eliminado correctamente.'); redirect('index.php'); }
    catch (PDOException $ex) { $error = dbMessage($ex); }
}
require __DIR__ . '/../../includes/header.php';
?>
<div class="page-kicker">Catálogo / Tiendas</div><h1 class="page-title">Eliminar tienda</h1><p class="page-desc">Confirma la operación antes de continuar.</p><section class="panel p-4 danger-panel">
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<h2>¿Eliminar este registro?</h2><p class="mb-1"><strong><?= e($data['nombre_tienda']) ?></strong></p><p class="text-muted">Código: <?= e($data['id_tienda']) ?></p><p>Esta acción no se puede deshacer.</p><form method="post" class="d-flex gap-2"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="btn btn-danger" type="submit">Sí, eliminar</button><a class="btn btn-outline-secondary" href="index.php">Cancelar</a></form></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>