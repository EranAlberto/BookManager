<?php
// Ejecutar únicamente con una base de datos de pruebas. Los cambios se revierten.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../models/Validation.php';
require __DIR__ . '/../models/Tienda.php';
require __DIR__ . '/../models/Titulo.php';
$db = (new Database())->connect(); $s = new Tienda($db); $t = new Titulo($db);
function verify(bool $ok, string $message): void { if (!$ok) throw new RuntimeException($message); echo "OK: $message\n"; }
$db->beginTransaction();
try {
    $pubs = $t->getEditoriales(); if (!$pubs) throw new RuntimeException('Importa primero publicadores.');
    $storeId = 'Z'.strtoupper(bin2hex(random_bytes(2))); $storeId = substr($storeId,0,4);
    $bookId = 'Z'.strtoupper(substr(bin2hex(random_bytes(3)),0,5));
    if ($s->getById($storeId) || $t->getById($bookId)) throw new RuntimeException('Código de prueba ocupado; vuelve a ejecutar.');
    $store = ['id_tienda'=>$storeId,'nombre_tienda'=>'Prueba de integración'];
    $s->create($store); verify($s->getById($storeId)['nombre_tienda']===$store['nombre_tienda'],'Crear y leer tienda');
    $s->update($storeId,array_replace($store,['nombre_tienda'=>'Tienda actualizada'])); verify($s->getById($storeId)['nombre_tienda']==='Tienda actualizada','Actualizar tienda');
    $s->delete($storeId); verify($s->getById($storeId)===null,'Eliminar tienda');
    $book=['id_titulo'=>$bookId,'titulo'=>'Prueba de integración','tipo'=>'Prueba','id_pub'=>$pubs[0]['id_pub'],'precio'=>'10.50','avance'=>'0','total_ventas'=>'0','fecha_pub'=>date('Y-m-d'),'contrato'=>'1'];
    $t->create($book); verify($t->getById($bookId)['titulo']===$book['titulo'],'Crear y leer título');
    $t->update($bookId,array_replace($book,['precio'=>'15.00'])); verify((float)$t->getById($bookId)['precio']===15.0,'Actualizar título');
    $t->delete($bookId); verify($t->getById($bookId)===null,'Eliminar título');
    $s->getAll(); $t->getAll(); echo "Pruebas MySQL completadas.\n";
} finally { if ($db->inTransaction()) $db->rollBack(); }
