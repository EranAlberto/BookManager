<?php
final class Titulo
{
    private PDO $db;
    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private string $precio = '0';
    private string $avance = '0';
    private int $total_ventas = 0;
    private string $notas = '';
    private string $fecha_pub = '';
    private int $contrato = 0;

    public function __construct(PDO $db) { $this->db = $db; }

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT t.*, p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON t.id_pub = p.id_pub ORDER BY t.titulo, t.id_titulo');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getEditoriales(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub, id_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $datos): void
    {
        $params = $this->validar($datos);
        $stmt = $this->db->prepare('INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato) VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)');
        $stmt->execute($params);
    }

    public function update(string $id, array $datos): void
    {
        $datos['id_titulo'] = $id;
        $params = $this->validar($datos);
        $stmt = $this->db->prepare('UPDATE titulos SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub, precio = :precio, avance = :avance, total_ventas = :total_ventas, notas = :notas, fecha_pub = :fecha_pub, contrato = :contrato WHERE id_titulo = :id_titulo');
        $stmt->execute($params);
    }

    public function delete(string $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function validar(array $datos): array
    {
        $this->id_titulo = strtoupper(Validation::text($datos, 'id_titulo', 'Código del libro', 6, true));
        if (!preg_match('/^[A-Z0-9]{1,6}$/D', $this->id_titulo)) { throw new InvalidArgumentException('El código debe tener de 1 a 6 letras o números.'); }
        $this->titulo = Validation::text($datos, 'titulo', 'Título', 80, true);
        $this->tipo = Validation::text($datos, 'tipo', 'Categoría', 20, true);
        $this->id_pub = Validation::text($datos, 'id_pub', 'Editorial', 4, true);
        $stmt = $this->db->prepare('SELECT id_pub FROM publicadores WHERE id_pub = :id');
        $stmt->execute(['id' => $this->id_pub]);
        if (!$stmt->fetch()) { throw new InvalidArgumentException('Selecciona una editorial existente.'); }
        $this->precio = Validation::money($datos, 'precio', 'Precio');
        $this->avance = Validation::money($datos, 'avance', 'Anticipo');
        $this->total_ventas = Validation::integer($datos, 'total_ventas', 'Total de ventas');
        $this->notas = Validation::text($datos, 'notas', 'Notas', 200);
        $this->fecha_pub = Validation::date($datos, 'fecha_pub');
        $contrato = $datos['contrato'] ?? '0';
        if (!in_array($contrato, ['0', '1', 0, 1], true)) { throw new InvalidArgumentException('Contrato no válido.'); }
        $this->contrato = (int) $contrato;
        return ['id_titulo' => $this->id_titulo, 'titulo' => $this->titulo, 'tipo' => $this->tipo, 'id_pub' => $this->id_pub, 'precio' => $this->precio, 'avance' => $this->avance, 'total_ventas' => $this->total_ventas, 'notas' => $this->notas, 'fecha_pub' => $this->fecha_pub, 'contrato' => $this->contrato];
    }
}
