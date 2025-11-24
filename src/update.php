<?php
// Autoload
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\SessionService;
use App\Services\ProductosService;

// --- Control de sesión y permisos (SOLO ADMIN) ---
SessionService::start();

if (!SessionService::isAdmin()) {
    SessionService::setFlash('No tienes permisos para editar productos.');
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

// 2. Obtener producto
$productoService = new ProductosService();
$producto = $productoService->findById($id); // ajusta si tu método se llama distinto

if (!$producto) {
    SessionService::setFlash('El producto indicado no existe.');
    header('Location: index.php');
    exit;
}

$errores = [];

// 3. Si se ha enviado el formulario (POST), procesamos actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marca  = trim($_POST['marca']  ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $precio = trim($_POST['precio'] ?? '');
    $stock  = trim($_POST['stock']  ?? '');

    // Validación muy básica
    if ($marca === '') {
        $errores[] = 'La marca es obligatoria.';
    }
    if ($modelo === '') {
        $errores[] = 'El modelo es obligatorio.';
    }
    if ($precio === '' || !is_numeric($precio)) {
        $errores[] = 'El precio debe ser un número.';
    }
    if ($stock === '' || !ctype_digit($stock)) {
        $errores[] = 'El stock debe ser un número entero.';
    }

    if (empty($errores)) {
        // Actualizar propiedades del objeto Producto
        $producto->marca  = $marca;
        $producto->modelo = $modelo;
        $producto->precio = (float)$precio;
        $producto->stock  = (int)$stock;

        // Llamar al servicio para guardar cambios
        $ok = $productoService->update($producto); // ajusta si tu método se llama distinto

        if ($ok) {
            SessionService::setFlash('Producto actualizado correctamente.');
            header('Location: index.php');
            exit;
        } else {
            $errores[] = 'No se ha podido guardar el producto en la base de datos.';
        }
    }
}

// 4. Mostrar formulario de edición
include __DIR__ . '/views/layout/header.php';
?>

<h1 class="mb-4">Editar Producto</h1>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errores as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="update.php?id=<?= (int)$producto->getId() ?>">
    <div class="mb-3">
        <label class="form-label">Marca</label>
        <input type="text" name="marca" class="form-control"
               value="<?= htmlspecialchars($producto->marca ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Modelo</label>
        <input type="text" name="modelo" class="form-control"
               value="<?= htmlspecialchars($producto->modelo ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="text" name="precio" class="form-control"
               value="<?= htmlspecialchars((string)($producto->precio ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control"
               value="<?= (int)($producto->stock ?? 0) ?>">
    </div>

    <button type="submit" class="btn btn-primary">Guardar cambios</button>
    <a href="index.php" class="btn btn-secondary ms-2">Volver</a>
</form>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
