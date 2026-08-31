<?php
declare(strict_types=1);

final class ProveedorController
{
    public function __construct(private ProveedorService $service) {}

    public function index(): void
    {
        $data = $this->service->list($_GET['estado'] ?? null, $_GET['search'] ?? null);
        respond(200, ['success'=>true, 'data'=>$data]);
    }

    public function store(): void
    {
        try { $data = $this->service->create(jsonInput()); respond(201, ['success'=>true,'message'=>'Proveedor creado correctamente.','data'=>$data]); }
        catch (InvalidArgumentException $e) { respond(400, ['success'=>false,'message'=>$e->getMessage()]); }
        catch (PDOException $e) {
            if ((int)$e->errorInfo[1] === 1062) respond(409, ['success'=>false,'message'=>'El NIT ya está registrado.']); else throw $e;
        }
    }
}
