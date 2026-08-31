<?php
declare(strict_types=1);

final class ProductoRepository
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query('SELECT id, nombre, codigo, descripcion, categoria, precio, stock, estado, created_at, updated_at FROM productos ORDER BY id DESC')->fetchAll();
    }

    public function create(array $data): array
    {
        $sql = 'INSERT INTO productos (nombre, codigo, descripcion, categoria, precio, stock, estado) VALUES (:nombre,:codigo,:descripcion,:categoria,:precio,:stock,:estado)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        return $this->find((int)$this->db->lastInsertId());
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM productos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
