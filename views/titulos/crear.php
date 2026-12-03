<?php
require __DIR__ . '/../../includes/bootstrap.php';
$base = '../../'; $active = 'titulos'; $model = new Titulo(db());
$pageTitle = 'Crear título'; $editing = false; $error = '';
$data = ['precio'=>'0.00','avance'=>'0.00','total_ventas'=>0,'contrato'=>0,'fecha_pub'=>date('Y-m-d')];
$editoriales = $model->getEditoriales();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf(); $data = array_replace($data, $_POST);
    try { $model->create($_POST); flash('Se registró el título correctamente.'); redirect('index.php'); }
    catch (InvalidArgumentException $ex) { $error = $ex->getMessage(); }
    catch (PDOException $ex) { $error = dbMessage($ex); }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
