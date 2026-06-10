<?php

require_once __DIR__ . '/../controllers/CamisetaController.php';
require_once __DIR__ . '/../controllers/ClienteController.php';
require_once __DIR__ . '/../controllers/TallaController.php';
require_once __DIR__ . '/../controllers/PrecioController.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

/*
|--------------------------------------------------------------------------
| Ajuste para servidor local
|--------------------------------------------------------------------------
| Si el proyecto se ejecuta desde /public, las rutas quedan limpias.
| Ejemplo:
| http://localhost:8000/api/camisetas
|--------------------------------------------------------------------------
*/

if ($uri === '/') {
    echo json_encode([
        'success' => true,
        'message' => 'API TodoCamisetas funcionando correctamente',
        'endpoints' => [
            'GET /api/camisetas',
            'GET /api/clientes',
            'GET /api/tallas'
        ]
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| RUTAS DE CAMISETAS
|--------------------------------------------------------------------------
*/

// Listar camisetas
if ($method === 'GET' && preg_match('#^/api/camisetas$#', $uri)) {
    CamisetaController::index();
    exit;
}

// Ver camiseta por ID
if ($method === 'GET' && preg_match('#^/api/camisetas/([0-9]+)$#', $uri, $matches)) {
    CamisetaController::show((int)$matches[1]);
    exit;
}

// Crear camiseta
if ($method === 'POST' && preg_match('#^/api/camisetas$#', $uri)) {
    CamisetaController::store();
    exit;
}

// Actualizar camiseta
if ($method === 'PUT' && preg_match('#^/api/camisetas/([0-9]+)$#', $uri, $matches)) {
    CamisetaController::update((int)$matches[1]);
    exit;
}

// Eliminar camiseta
if ($method === 'DELETE' && preg_match('#^/api/camisetas/([0-9]+)$#', $uri, $matches)) {
    CamisetaController::destroy((int)$matches[1]);
    exit;
}

/*
|--------------------------------------------------------------------------
| RUTAS DE CLIENTES
|--------------------------------------------------------------------------
*/

// Listar clientes
if ($method === 'GET' && preg_match('#^/api/clientes$#', $uri)) {
    ClienteController::index();
    exit;
}

// Ver cliente por ID
if ($method === 'GET' && preg_match('#^/api/clientes/([0-9]+)$#', $uri, $matches)) {
    ClienteController::show((int)$matches[1]);
    exit;
}

// Crear cliente
if ($method === 'POST' && preg_match('#^/api/clientes$#', $uri)) {
    ClienteController::store();
    exit;
}

// Actualizar cliente
if ($method === 'PUT' && preg_match('#^/api/clientes/([0-9]+)$#', $uri, $matches)) {
    ClienteController::update((int)$matches[1]);
    exit;
}

// Eliminar cliente
if ($method === 'DELETE' && preg_match('#^/api/clientes/([0-9]+)$#', $uri, $matches)) {
    ClienteController::destroy((int)$matches[1]);
    exit;
}

/*
|--------------------------------------------------------------------------
| RUTAS DE TALLAS
|--------------------------------------------------------------------------
*/

// Listar tallas
if ($method === 'GET' && preg_match('#^/api/tallas$#', $uri)) {
    TallaController::index();
    exit;
}

// Ver talla por ID
if ($method === 'GET' && preg_match('#^/api/tallas/([0-9]+)$#', $uri, $matches)) {
    TallaController::show((int)$matches[1]);
    exit;
}

// Crear talla
if ($method === 'POST' && preg_match('#^/api/tallas$#', $uri)) {
    TallaController::store();
    exit;
}

// Actualizar talla
if ($method === 'PUT' && preg_match('#^/api/tallas/([0-9]+)$#', $uri, $matches)) {
    TallaController::update((int)$matches[1]);
    exit;
}

// Eliminar talla
if ($method === 'DELETE' && preg_match('#^/api/tallas/([0-9]+)$#', $uri, $matches)) {
    TallaController::destroy((int)$matches[1]);
    exit;
}

/*
|--------------------------------------------------------------------------
| RUTAS DE RELACIÓN CAMISETAS - TALLAS
|--------------------------------------------------------------------------
*/

// Ver tallas asociadas a una camiseta
if ($method === 'GET' && preg_match('#^/api/camisetas/([0-9]+)/tallas$#', $uri, $matches)) {
    CamisetaController::tallas((int)$matches[1]);
    exit;
}

// Asignar talla a camiseta
if ($method === 'POST' && preg_match('#^/api/camisetas/([0-9]+)/tallas$#', $uri, $matches)) {
    CamisetaController::asignarTalla((int)$matches[1]);
    exit;
}

// Quitar talla de camiseta
if ($method === 'DELETE' && preg_match('#^/api/camisetas/([0-9]+)/tallas/([0-9]+)$#', $uri, $matches)) {
    CamisetaController::quitarTalla((int)$matches[1], (int)$matches[2]);
    exit;
}

/*
|--------------------------------------------------------------------------
| RUTAS DE PRECIO FINAL
|--------------------------------------------------------------------------
*/

// Obtener precio final de una camiseta según cliente
if ($method === 'GET' && preg_match('#^/api/camisetas/([0-9]+)/precio$#', $uri, $matches)) {
    PrecioController::precioFinal((int)$matches[1]);
    exit;
}

// Listar camisetas con precio final para un cliente
if ($method === 'GET' && preg_match('#^/api/clientes/([0-9]+)/camisetas$#', $uri, $matches)) {
    PrecioController::camisetasPorCliente((int)$matches[1]);
    exit;
}

/*
|--------------------------------------------------------------------------
| RUTA NO ENCONTRADA
|--------------------------------------------------------------------------
*/

http_response_code(404);

echo json_encode([
    'success' => false,
    'error' => 'Ruta no encontrada',
    'method' => $method,
    'uri' => $uri
]);