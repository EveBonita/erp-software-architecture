<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Proveedor.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../repositories/ProveedorRepository.php';
require_once __DIR__ . '/../repositories/ProductoRepository.php';
require_once __DIR__ . '/../services/ProveedorService.php';
require_once __DIR__ . '/../services/ProductoService.php';
require_once __DIR__ . '/../controllers/ProveedorController.php';
require_once __DIR__ . '/../controllers/ProductoController.php';
require_once __DIR__ . '/../routes/api.php';

try { routeApi(getDatabaseConnection()); }
catch (Throwable $e) {
    error_log($e->getMessage());
    respond(500, ['success'=>false,'message'=>'Ocurrió un error interno. Verifique la configuración del servidor.']);
}
