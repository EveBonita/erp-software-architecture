<?php
declare(strict_types=1);

final class ProductoService
{
    public function __construct(private ProductoRepository $repository) {}

    public function list(): array { return $this->repository->all(); }

    public function create(array $input): array
    {
        $required = ['nombre','codigo','descripcion','categoria','precio','stock','estado'];
        foreach ($required as $field) if (!isset($input[$field]) || trim((string)$input[$field]) === '') throw new InvalidArgumentException("El campo {$field} es obligatorio.");
        if (!is_numeric($input['precio']) || (float)$input['precio'] < 0) throw new InvalidArgumentException('El precio debe ser un número mayor o igual a 0.');
        if (filter_var($input['stock'], FILTER_VALIDATE_INT) === false || (int)$input['stock'] < 0) throw new InvalidArgumentException('El stock debe ser un entero mayor o igual a 0.');
        if (!in_array($input['estado'], ['Activo','Inactivo'], true)) throw new InvalidArgumentException('El estado no es válido.');
        return $this->repository->create([
            'nombre'=>trim($input['nombre']), 'codigo'=>trim($input['codigo']), 'descripcion'=>trim($input['descripcion']),
            'categoria'=>trim($input['categoria']), 'precio'=>(float)$input['precio'], 'stock'=>(int)$input['stock'], 'estado'=>$input['estado']
        ]);
    }
}
