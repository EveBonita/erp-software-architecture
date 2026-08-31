<?php
declare(strict_types=1);

final class ProveedorService
{
    public function __construct(private ProveedorRepository $repository) {}

    public function list(?string $estado, ?string $search): array
    {
        return $this->repository->all($estado, $search);
    }

    public function create(array $input): array
    {
        $required = ['razon_social','nit','contacto','email','telefono','direccion','ciudad','estado'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || trim((string)$input[$field]) === '') {
                throw new InvalidArgumentException("El campo {$field} es obligatorio.");
            }
        }
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('El correo electrónico no es válido.');
        if (!preg_match('/^[0-9+()\-\s]{7,20}$/', $input['telefono'])) throw new InvalidArgumentException('El teléfono no es válido.');
        if (!in_array($input['estado'], ['Activo','Inactivo'], true)) throw new InvalidArgumentException('El estado no es válido.');
        return $this->repository->create([
            'razon_social' => trim($input['razon_social']), 'nit' => trim($input['nit']), 'contacto' => trim($input['contacto']),
            'email' => trim($input['email']), 'telefono' => trim($input['telefono']), 'direccion' => trim($input['direccion']),
            'ciudad' => trim($input['ciudad']), 'estado' => $input['estado']
        ]);
    }
}
