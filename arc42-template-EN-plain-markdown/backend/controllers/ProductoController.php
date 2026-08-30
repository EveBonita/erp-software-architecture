<?php
declare(strict_types=1);

final class ProductoController
{
    public function __construct(private ProductoService $service) {}
    public function index(): void { respond(200, ['success'=>true,'data'=>$this->service->list()]); }
    public function store(): void
    {
        try { respond(201, ['success'=>true,'message'=>'Producto creado correctamente.','data'=>$this->service->create(jsonInput())]); }
        catch (InvalidArgumentException $e) { respond(400, ['success'=>false,'message'=>$e->getMessage()]); }
        catch (PDOException $e) {
            if ((int)$e->errorInfo[1] === 1062) respond(409, ['success'=>false,'message'=>'El código del producto ya está registrado.']); else throw $e;
        }
    }
}
