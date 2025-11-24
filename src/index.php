<?php
// Autoload de Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Importamos servicios
use config\Config;
use App\Services\ProductosService;
use App\Services\SessionService;

// 1. Iniciar sesión y obtener datos de usuario
SessionService::start();
$flash       = SessionService::getFlash();
$isLoggedIn  = SessionService::isLoggedIn();
$isAdmin     = SessionService::isAdmin();
$currentUser = SessionService::getUser();

// 2. Búsqueda por marca o modelo (parámetro GET 'q')
$q = trim($_GET['q'] ?? '');

// 3. Crear el servicio de productos y obtener el listado
$productoService = new ProductosService();
$productos       = $productoService->searchByMarcaOrModelo($q);

// 3.5. URL base de las imágenes subidas
$config    = Config::getInstance();
$uploadUrl = $config->getUploadUrl();

// 4. Incluir la cabecera HTML
include __DIR__ . '/views/layout/header.php';
?>

<h1 class="mb-3">Listado de Productos</h1>

<?php if ($flash): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
  </div>
<?php endif; ?>

<!-- Formulario de búsqueda -->
<form class="row g-2 mb-3" method="get" action="index.php">
  <div class="col-lg-4 col-md-5">
    <input
      type="text"
      name="q"
      class="form-control"
      placeholder="Marca o Modelo"
      value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>"
    >
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-primary">Buscar</button>
  </div>
  <div class="col-auto">
    <a href="index.php" class="btn btn-outline-secondary">Limpiar</a>
  </div>
</form>

<!-- Tabla de productos -->
<table class="table table-striped table-hover align-middle">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Marca</th>
      <th>Modelo</th>
      <th>Precio</th>
      <th>Stock</th>
      <th>Imagen</th>
      <th class="text-center">Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($productos)): ?>
      <tr>
        <td colspan="7" class="text-center text-muted">
          No hay productos que coincidan con la búsqueda.
        </td>
      </tr>
    <?php else: ?>
      <?php foreach ($productos as $producto): ?>
        <tr>
          <td><?= (int)($producto->getId() ?? 0) ?></td>
          <td><?= htmlspecialchars($producto->marca ?? '', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($producto->modelo ?? '', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= number_format((float)($producto->precio ?? 0), 2, ',', '.') ?> €</td>
          <td><?= (int)($producto->stock ?? 0) ?></td>
          <td>
            <?php
              $imgValue = $producto->imagen ?? '';

              if ($imgValue) {
                  if (preg_match('#^https?://#i', $imgValue)) {
                      // URL completa
                      $imgSrc = $imgValue;
                  } else {
                      // Nombre de archivo en /uploads
                      $imgSrc = $uploadUrl . $imgValue;
                  }
              } else {
                  // Placeholder si no hay imagen
                  $imgSrc = 'https://via.placeholder.com/100x60?text=Instrumento';
              }
            ?>
            <img
              src="<?= htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8') ?>"
              alt="Imagen del producto"
              class="img-thumbnail"
              style="max-width: 100px;"
            >
          </td>
          <td class="text-center">
            <!-- Detalles siempre está visible -->
            <a href="details.php?id=<?= (int)($producto->getId() ?? 0) ?>"
               class="btn btn-primary btn-sm me-1">
              Detalles
            </a>

            <!-- Editar: sólo admin puede guardar cambios (update.php controla de nuevo) -->
            <a href="update.php?id=<?= (int)($producto->getId() ?? 0) ?>" 
               class="btn btn-warning btn-sm me-1">
              Editar
            </a>

            <!-- Imagen: formulario para cambiar la imagen (lo controlará update_image.php) -->
            <a href="update_image.php?id=<?= (int)($producto->getId() ?? 0) ?>" 
               class="btn btn-info btn-sm me-1">
              Imagen
            </a>

            <!-- Eliminar: confirmación sólo para admin; delete.php vuelve a comprobar permisos -->
            <?php if ($isAdmin): ?>
              <a href="delete.php?id=<?= (int)($producto->getId() ?? 0) ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?');">
                Eliminar
              </a>
            <?php else: ?>
              <a href="delete.php?id=<?= (int)($producto->getId() ?? 0) ?>"
                 class="btn btn-danger btn-sm">
                Eliminar
              </a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>

<div class="mt-3">
  <?php if ($isAdmin): ?>
    <a href="create.php" class="btn btn-success">
      Nuevo Producto
    </a>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
