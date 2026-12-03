<?php
final class Tienda
{
    private PDO $db;
    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';

    public function __construct(PDO $db) { $this->db = $db; }

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos FROM tiendas ORDER BY nombre_tienda, id_tienda');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $datos): void
    {
        $params = $this->validar($datos);
        $stmt = $this->db->prepare('INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)');
        $stmt->execute($params);
    }

    public function update(string $id, array $datos): void
    {
        $datos['id_tienda'] = $id;
        $params = $this->validar($datos);
        $stmt = $this->db->prepare('UPDATE tiendas SET nombre_tienda = :nombre_tienda, direcc_tienda = :direcc_tienda, ciudad = :ciudad, estado = :estado, pais = :pais, cod_postal = :cod_postal, terminos = :terminos WHERE id_tienda = :id_tienda');
        $stmt->execute($params);
    }

    public function delete(string $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function validar(array $datos): array
    {
        $this->id_tienda = strtoupper(Validation::text($datos, 'id_tienda', 'Código de tienda', 4, true));
        if (!preg_match('/^[A-Z0-9]{1,4}$/D', $this->id_tienda)) {
            throw new InvalidArgumentException('El código debe tener de 1 a 4 letras o números.');
        }
        $this->nombre_tienda = Validation::text($datos, 'nombre_tienda', 'Nombre de la tienda', 40, true);
        $this->direcc_tienda = Validation::text($datos, 'direcc_tienda', 'Dirección', 40);
        $this->ciudad = Validation::text($datos, 'ciudad', 'Ciudad', 20);
        $this->estado = Validation::text($datos, 'estado', 'Provincia o estado', 20);
        $this->pais = Validation::text($datos, 'pais', 'País', 30);
        $this->cod_postal = Validation::text($datos, 'cod_postal', 'Código postal', 10);
        $this->terminos = Validation::text($datos, 'terminos', 'Términos de pago', 20);
        return ['id_tienda' => $this->id_tienda, 'nombre_tienda' => $this->nombre_tienda, 'direcc_tienda' => $this->direcc_tienda, 'ciudad' => $this->ciudad, 'estado' => $this->estado, 'pais' => $this->pais, 'cod_postal' => $this->cod_postal, 'terminos' => $this->terminos];
    }
}
