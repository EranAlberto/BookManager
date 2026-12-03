<?php
require __DIR__ . '/../../includes/bootstrap.php';
$base = '../../'; $active = 'tiendas'; $model = new Tienda(db());
$pageTitle = 'Crear tienda'; $editing = false; $error = '';
$data = ['pais'=>'República Dominicana'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf(); $data = array_replace($data, $_POST);
    try { $model->create($_POST); flash('Se registró la tienda correctamente.'); redirect('index.php'); }
    catch (InvalidArgumentException $ex) { $error = $ex->getMessage(); }
    catch (PDOException $ex) { $error = dbMessage($ex); }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
