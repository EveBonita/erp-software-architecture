<?php
declare(strict_types=1);

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function jsonInput(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '{}', true);
    if (!is_array($data)) respond(400, ['success'=>false,'message'=>'El cuerpo de la solicitud no es un JSON válido.']);
    return $data;
}

function routeApi(PDO $db): void
{
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = preg_replace('#^/index\.php#', '', $path);
    $path = rtrim($path, '/') ?: '/';

    $proveedorController = new ProveedorController(new ProveedorService(new ProveedorRepository($db)));
    $productoController = new ProductoController(new ProductoService(new ProductoRepository($db)));

    if ($path === '/api/proveedores' && $method === 'GET') $proveedorController->index();
    if ($path === '/api/proveedores' && $method === 'POST') $proveedorController->store();
    if ($path === '/api/productos' && $method === 'GET') $productoController->index();
    if ($path === '/api/productos' && $method === 'POST') $productoController->store();
    if ($path === '/api/dashboard' && $method === 'GET') {
        $products = (int)$db->query('SELECT COUNT(*) FROM productos')->fetchColumn();
        $suppliers = (int)$db->query('SELECT COUNT(*) FROM proveedores')->fetchColumn();
        $lowStock = (int)$db->query("SELECT COUNT(*) FROM productos WHERE stock <= 5 AND estado = 'Activo'")->fetchColumn();
        $activeSuppliers = (int)$db->query("SELECT COUNT(*) FROM proveedores WHERE estado = 'Activo'")->fetchColumn();
        respond(200, ['success'=>true,'data'=>['total_productos'=>$products,'total_proveedores'=>$suppliers,'stock_bajo'=>$lowStock,'proveedores_activos'=>$activeSuppliers]]);
    }
    respond(404, ['success'=>false,'message'=>'Endpoint no encontrado.']);
}
