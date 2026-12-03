<?php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/../models/Validation.php';
require __DIR__ . '/../models/Tienda.php';
require __DIR__ . '/../models/Titulo.php';
class FakeStatement extends PDOStatement {
    public function __construct(private FakePDO $owner, private string $sql) {}
    public function execute(?array $params = null): bool { $this->owner->calls[] = [$this->sql, $params]; return true; }
    public function fetch(int $mode = PDO::FETCH_DEFAULT, int $cursorOrientation = PDO::FETCH_ORI_NEXT, int $cursorOffset = 0): mixed { return $this->owner->found ? ['id_pub'=>'P001'] : false; }
    public function fetchAll(int $mode = PDO::FETCH_DEFAULT, mixed ...$args): array { return []; }
    public function fetchColumn(int $column = 0): mixed { return 3; }
}
class FakePDO extends PDO {
    public array $calls = []; public bool $found = true;
    public function __construct() {}
    public function prepare(string $query, array $options = []): PDOStatement|false { return new FakeStatement($this, $query); }
}
$n = 0;
function check(bool $condition, string $name): void { global $n; if (!$condition) { throw new RuntimeException('FALLO: '.$name); } echo 'OK: '.$name.PHP_EOL; $n++; }
function rejects(callable $test, string $name): void { try { $test(); } catch (InvalidArgumentException $e) { check(true,$name); return; } check(false,$name); }
$db = new FakePDO(); $stores = new Tienda($db); $books = new Titulo($db);
$store = ['id_tienda'=>'T999','nombre_tienda'=>'Librería de prueba'];
$book = ['id_titulo'=>'L99999','titulo'=>'Libro de prueba','tipo'=>'Tecnología','id_pub'=>'P001','precio'=>'12.50','avance'=>'0','total_ventas'=>'0','notas'=>'','fecha_pub'=>'2026-12-03','contrato'=>'1'];
$stores->create($store); check($db->calls[0][1]['nombre_tienda']==='Librería de prueba','Tienda: parámetros de creación');
$stores->getAll(); check(str_starts_with(end($db->calls)[0],'SELECT'),'Tienda: listar');
$stores->getById('T999'); check(end($db->calls)[1]['id']==='T999','Tienda: consultar por código');
$stores->update('T999',array_replace($store,['nombre_tienda'=>'Actualizada'])); check(end($db->calls)[1]['id_tienda']==='T999','Tienda: actualizar');
$stores->delete('T999'); check(end($db->calls)[1]['id']==='T999','Tienda: eliminar');
rejects(fn()=>$stores->create(['id_tienda'=>'T999','nombre_tienda'=>'  ']),'Tienda: nombre vacío');
rejects(fn()=>$stores->create(['id_tienda'=>'12345','nombre_tienda'=>'Nombre']),'Tienda: código demasiado largo');
$books->create($book); check(end($db->calls)[1]['precio']==='12.50','Título: parámetros de creación');
$books->getAll(); check(str_contains(end($db->calls)[0],'JOIN publicadores'),'Título: listado con editorial');
$books->getById('L99999'); check(end($db->calls)[1]['id']==='L99999','Título: consulta por código');
$books->getEditoriales(); check(str_contains(end($db->calls)[0],'FROM publicadores'),'Título: consulta de editoriales');
$books->update('L99999',$book); check(end($db->calls)[1]['id_titulo']==='L99999','Título: actualizar');
$books->delete('L99999'); check(end($db->calls)[1]['id']==='L99999','Título: eliminar');
rejects(fn()=>$books->create(array_replace($book,['precio'=>'-1'])),'Título: precio negativo');
rejects(fn()=>$books->create(array_replace($book,['precio'=>'1.234'])),'Título: demasiados decimales');
rejects(fn()=>$books->create(array_replace($book,['fecha_pub'=>'2026-02-30'])),'Título: fecha inválida');
rejects(fn()=>$books->create(array_replace($book,['total_ventas'=>'-1'])),'Título: ventas negativas');
$db->found=false; rejects(fn()=>$books->create($book),'Título: editorial inexistente');
check($stores->count()===3 && $books->count()===3,'Contadores del dashboard');
echo "Total: $n pruebas simuladas superadas. No reemplazan la prueba MySQL real.".PHP_EOL;
