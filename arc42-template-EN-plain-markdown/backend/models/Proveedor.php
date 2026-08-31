<?php
declare(strict_types=1);

final class Proveedor
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $razonSocial,
        public readonly string $nit,
        public readonly string $contacto,
        public readonly string $email,
        public readonly string $telefono,
        public readonly string $direccion,
        public readonly string $ciudad,
        public readonly string $estado,
    ) {}
}
