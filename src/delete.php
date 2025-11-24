<?php
// Autoload
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\SessionService;
use App\Services\ProductosService;

// --- Control de sesión y permisos (SOLO ADMIN) ---
SessionService::start();

if (!SessionService::isAdmin()) {
    SessionService::setFlash('No tienes permisos para eliminar productos.');
    header('Location: index.php');
    exit;
}
// -----------------------------------------------

// 1. Validar id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    SessionService::setFlash('Identificador de producto no válido.');
    header('Location: index.php');
    exit;
}

// 2. Intentar borrar
$productoService = new ProductosService();

$ok = $productoService->delete($id); // ajusta si tu método se llama distinto

if ($ok) {
    SessionService::setFlash('Producto eliminado correctamente.');
} else {
    SessionService::setFlash('No se ha podido eliminar el producto.');
}

// 3. Volver al índice
header('Location: index.php');
exit;
