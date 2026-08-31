<?php
declare(strict_types=1);

final class ProveedorRepository
{
    public function __construct(private PDO $db) {}

    public function all(?string $estado = null, ?string $search = null): array
    {
        $sql = 'SELECT id, razon_social, nit, contacto, email, telefono, direccion, ciudad, estado, created_at, updated_at FROM proveedores';
        $where = [];
        $params = [];
        if ($estado) { $where[] = 'estado = :estado'; $params['estado'] = $estado; }
        if ($search) {
            $where[] = '(razon_social LIKE :search OR nit LIKE :search OR contacto LIKE :search OR email LIKE :search OR ciudad LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function create(array $data): array
    {
        $sql = 'INSERT INTO proveedores (razon_social, nit, contacto, email, telefono, direccion, ciudad, estado) VALUES (:razon_social,:nit,:contacto,:email,:telefono,:direccion,:ciudad,:estado)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        $id = (int)$this->db->lastInsertId();
        return $this->find($id);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM proveedores WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
