<?php
// Autoload de Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\ProductosService;
use App\Services\CategoriasService;
use App\Services\SessionService;

// Iniciamos la sesión
SessionService::start();

// 1. Recoger y validar el parámetro "id" de la URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === null || $id === false || $id <= 0) {
    // id no válido -> mensaje y redirección al listado
    SessionService::setFlash('El producto solicitado no existe.');
    header('Location: index.php');
    exit;
}

// 2. Crear los servicios
$productosService  = new ProductosService();
$categoriasService = new CategoriasService();

// 3. Buscar el producto en la base de datos
$producto = $productosService->findById($id);

if ($producto === null || $producto->isDeleted) {
    // No se ha encontrado o está marcado como borrado
    SessionService::setFlash('El producto solicitado no existe.');
    header('Location: index.php');
    exit;
}

// 4. Obtener el nombre de la categoría (si tiene)
$categoriaNombre = 'Sin categoría';
$categoriaId     = $producto->categoriaId ?? null;

if (!empty($categoriaId)) {
    $categoria = $categoriasService->findById($categoriaId);
    if ($categoria !== null) {
        $categoriaNombre = $categoria->nombre ?? $categoriaNombre;
    }
}

// 5. Preparar la URL de la imagen

// Nombre de archivo que viene de la BD (ej: "fender-azul.jpg")
$nombreImagen = $producto->imagen ?? '';

// Carpeta pública donde se sirven las imágenes
$carpetaImagenes = '/uploads/';

if (empty($nombreImagen)) {
    // Si NO hay imagen en la BD → usamos placeholder
    $imagenSrc = 'https://via.placeholder.com/300x200?text=Instrumento';
} else {
    // Si SÍ hay imagen → montamos la URL a partir de la carpeta + nombre
    // Quedaría algo como: /uploads/fender-azul.jpg
    $imagenSrc = $carpetaImagenes . $nombreImagen;
}


// 6. Incluir la cabecera HTML
include __DIR__ . '/views/layout/header.php';
?>

<h1 class="mb-4">Detalles del Producto</h1>

<dl class="row">
  <dt class="col-sm-3">ID:</dt>
  <dd class="col-sm-9"><?= (int)($producto->getId() ?? 0) ?></dd>

  <dt class="col-sm-3">Marca:</dt>
  <dd class="col-sm-9">
    <?= htmlspecialchars($producto->marca ?? '', ENT_QUOTES, 'UTF-8') ?>
  </dd>

  <dt class="col-sm-3">Modelo:</dt>
  <dd class="col-sm-9">
    <?= htmlspecialchars($producto->modelo ?? '', ENT_QUOTES, 'UTF-8') ?>
  </dd>

  <dt class="col-sm-3">Descripción:</dt>
  <dd class="col-sm-9">
    <?= nl2br(htmlspecialchars($producto->descripcion ?? '', ENT_QUOTES, 'UTF-8')) ?>
  </dd>

  <dt class="col-sm-3">Precio:</dt>
  <dd class="col-sm-9">
    <?= number_format((float)($producto->precio ?? 0), 2, ',', '.') ?> €
  </dd>

  <dt class="col-sm-3">Imagen:</dt>
  <dd class="col-sm-9">
    <img
      src="<?= htmlspecialchars($imagenSrc, ENT_QUOTES, 'UTF-8') ?>"
      alt="Imagen del producto"
      class="img-thumbnail"
      style="max-width: 250px;"
    >
  </dd>

  <dt class="col-sm-3">Stock:</dt>
  <dd class="col-sm-9">
    <?= (int)($producto->stock ?? 0) ?>
  </dd>

  <dt class="col-sm-3">Categoría:</dt>
  <dd class="col-sm-9">
    <?= htmlspecialchars($categoriaNombre, ENT_QUOTES, 'UTF-8') ?>
  </dd>
</dl>

<div class="mt-3">
  <a href="index.php" class="btn btn-primary">Volver</a>
</div>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
