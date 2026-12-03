<?php
require __DIR__ . '/../../includes/bootstrap.php';
$base = '../../'; $active = 'tiendas'; $model = new Tienda(db());
$pageTitle = 'Editar tienda'; $editing = true; $error = '';
$id = requestedId(); $data = recordOr404($model, $id);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf(); $data = array_replace($data, $_POST); $data['id_tienda'] = $id;
    try { $model->update($id, $_POST); flash('Se actualizó la tienda correctamente.'); redirect('index.php'); }
    catch (InvalidArgumentException $ex) { $error = $ex->getMessage(); }
    catch (PDOException $ex) { $error = dbMessage($ex); }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
