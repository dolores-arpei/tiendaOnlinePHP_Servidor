<?php
// src/update_image.php

// Autoload de Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

use config\Config;
use App\Services\SessionService;
use App\Services\ProductosService;

// --- Control de sesión y permisos (SOLO ADMIN) ---
SessionService::start();

if (!SessionService::isAdmin()) {
    SessionService::setFlash('No tienes permisos para actualizar la imagen de un producto.');
    header('Location: index.php');
    exit;
}

// URL base de las imágenes subidas
$config    = Config::getInstance();
$uploadUrl = $config->getUploadUrl();

// Mensaje flash (por si venimos de un error en update_image_file.php)
$flash = SessionService::getFlash();

// 1. Validar id recibido por GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    SessionService::setFlash('Identificador de producto no válido.');
    header('Location: index.php');
    exit;
}

// 2. Obtener el producto desde el servicio
$productoService = new ProductosService();
$producto        = $productoService->findById($id);

if (!$producto) {
    SessionService::setFlash('El producto indicado no existe.');
    header('Location: index.php');
    exit;
}

// 3. Incluir cabecera HTML
include __DIR__ . '/views/layout/header.php';
?>

<h1 class="mb-4">Actualizar Imagen Producto</h1>

<?php if ($flash): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
  </div>
<?php endif; ?>

<div class="mb-3">
  <p><strong>ID:</strong> <?= (int)$producto->getId() ?></p>
  <p><strong>Marca:</strong> <?= htmlspecialchars($producto->marca ?? '', ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Modelo:</strong> <?= htmlspecialchars($producto->modelo ?? '', ENT_QUOTES, 'UTF-8') ?></p>
</div>

<div class="mb-3">
  <label class="form-label d-block">Imagen actual:</label>
  <?php
    $imgValue = $producto->imagen ?? '';

    if ($imgValue) {
        if (preg_match('#^https?://#i', $imgValue)) {
            // Es una URL completa
            $imgSrc = $imgValue;
        } else {
            // Es un nombre de archivo en /uploads
            $imgSrc = rtrim($uploadUrl, '/') . '/' . $imgValue;
        }
    } else {
        // Placeholder si no hay imagen
        $imgSrc = 'https://via.placeholder.com/150x100?text=Sin+imagen';
    }
  ?>

  <img
    src="<?= htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8') ?>"
    alt="Imagen actual del producto"
    class="img-thumbnail mb-2"
    style="max-width: 150px;"
  >

  <?php if (!$imgValue): ?>
    <div class="form-text text-muted">
      No hay imagen personalizada para este producto.
    </div>
  <?php endif; ?>
</div>

<form method="post"
      action="update_image_file.php"
      enctype="multipart/form-data"
      class="mb-3">

  <!-- Enviamos el id del producto oculto -->
  <input type="hidden" name="id" value="<?= (int)$producto->getId() ?>">

  <div class="mb-3">
    <label class="form-label">Nueva imagen (JPEG o PNG):</label>
    <input type="file" name="imagen" class="form-control" accept="image/jpeg,image/png" required>
  </div>

  <button type="submit" class="btn btn-primary">Actualizar</button>
  <a href="index.php" class="btn btn-secondary ms-2">Volver</a>
</form>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
