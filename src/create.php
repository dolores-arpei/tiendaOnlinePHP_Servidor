<?php
// src/create.php

// 1. Autoload de Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

use config\Config;
use App\Services\SessionService;
use App\Services\CategoriasService;

// 2. Control de sesión: solo admin puede crear productos
SessionService::start();

if (!SessionService::isAdmin()) {
    SessionService::setFlash('Solo el usuario administrador puede crear productos.');
    header('Location: index.php');
    exit;
}

// 3. Conexión y servicios
$config     = Config::getInstance();
$pdo        = $config->getDb();

$catService = new CategoriasService();
$categorias = $catService->findAll();   // cargamos todas las categorías

// 4. Variables para mantener lo que escribe el usuario
$errores = [];

$old = [
    'marca'        => '',
    'modelo'       => '',
    'descripcion'  => '',
    'precio'       => '',
    'stock'        => '',
    'categoria_id' => '',
];

// 5. Si llega el formulario por POST, procesamos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 5.1 Recoger datos del formulario con trim
    $old['marca']        = trim($_POST['marca']        ?? '');
    $old['modelo']       = trim($_POST['modelo']       ?? '');
    $old['descripcion']  = trim($_POST['descripcion']  ?? '');
    $precioRaw           = trim($_POST['precio']       ?? '');
    $stockRaw            = trim($_POST['stock']        ?? '');
    $old['categoria_id'] = trim($_POST['categoria_id'] ?? '');

    // 5.2 Validaciones básicas
    if ($old['marca'] === '') {
        $errores[] = 'La marca es obligatoria.';
    }

    if ($old['modelo'] === '') {
        $errores[] = 'El modelo es obligatorio.';
    }

    if ($old['descripcion'] === '') {
        $errores[] = 'La descripción es obligatoria.';
    }

    // Precio
    $precio = null;
    $precioNormalizado = str_replace(',', '.', $precioRaw);
    if ($precioNormalizado === '' || !is_numeric($precioNormalizado)) {
        $errores[] = 'El precio debe ser un número.';
    } else {
        $precio = (float)$precioNormalizado;
        if ($precio < 0) {
            $errores[] = 'El precio no puede ser negativo.';
        }
    }

    // Stock
    $stock = null;
    if ($stockRaw === '' || !ctype_digit($stockRaw)) {
        $errores[] = 'El stock debe ser un número entero (0 o mayor).';
    } else {
        $stock = (int)$stockRaw;
    }

    // Categoría: aquí ya NO la tratamos como número,
    // porque en la BD es un UUID (cadena), no un int.
    $categoriaId = $old['categoria_id'];
    if ($categoriaId === '') {
        $errores[] = 'Debes seleccionar una categoría válida.';
    }

    // 5.3 Validar (opcionalmente) la imagen
    $hayImagen   = isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE;
    $tmpPath     = null;
    $ext         = null;

    if ($hayImagen) {

        if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            $errores[] = 'Error al subir la imagen.';
        } else {
            $file    = $_FILES['imagen'];
            $tmpPath = $file['tmp_name'];
            $name    = $file['name'];

            $allowedMime = ['image/jpeg', 'image/png'];
            $allowedExt  = ['jpg', 'jpeg', 'png'];

            $finfo    = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $tmpPath);
            finfo_close($finfo);

            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if (!in_array($mimeType, $allowedMime, true) || !in_array($ext, $allowedExt, true)) {
                $errores[] = 'La imagen debe ser JPEG o PNG.';
            }
        }
    }

    // 5.4 Si no hay errores, insertamos en la BD
    if (empty($errores)) {

        try {
            $pdo->beginTransaction();

            // 1º Insertar el producto (sin imagen aún) y recuperar id + uuid
            $sql = "INSERT INTO productos (marca, modelo, descripcion, precio, stock, categoria_id)
                    VALUES (:marca, :modelo, :descripcion, :precio, :stock, :categoria_id)
                    RETURNING id, uuid";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':marca'        => $old['marca'],
                ':modelo'       => $old['modelo'],
                ':descripcion'  => $old['descripcion'],
                ':precio'       => $precio,
                ':stock'        => $stock,
                ':categoria_id' => $categoriaId,   // ← cadena UUID, sin cast
            ]);

            $row          = $stmt->fetch(\PDO::FETCH_ASSOC);
            $productoId   = (int)$row['id'];
            $productoUuid = $row['uuid'];

            // 2º Si hay imagen válida, guardarla en /uploads y actualizar columna imagen
            if ($hayImagen && $tmpPath && $ext) {

                $uploadPath = rtrim($config->getUploadPath(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0775, true);
                }

                $fileName = $productoUuid . '.' . $ext;
                $destPath = $uploadPath . $fileName;

                if (!move_uploaded_file($tmpPath, $destPath)) {
                    throw new \Exception('No se ha podido mover el archivo de imagen.');
                }

                $sqlImg = "UPDATE productos
                           SET imagen = :imagen,
                               updated_at = CURRENT_TIMESTAMP
                           WHERE id = :id";

                $stmtImg = $pdo->prepare($sqlImg);
                $stmtImg->execute([
                    ':imagen' => $fileName,
                    ':id'     => $productoId,
                ]);
            }

            $pdo->commit();

            SessionService::setFlash('Producto creado correctamente.');
            header('Location: index.php');
            exit;

        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errores[] = 'Error al guardar en la base de datos: ' . $e->getMessage();
        }
    }
}

// 6. Mostrar el formulario
include __DIR__ . '/views/layout/header.php';
?>

<h1 class="mb-3">Nuevo producto</h1>

<?php if (!empty($errores)): ?>
  <div class="alert alert-danger">
    <strong>Revisa los siguientes puntos:</strong>
    <ul class="mb-0">
      <?php foreach ($errores as $err): ?>
        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post"
      action="create.php"
      enctype="multipart/form-data"
      class="row g-3">

  <div class="col-md-6">
    <label class="form-label">Marca *</label>
    <input
      type="text"
      name="marca"
      class="form-control"
      value="<?= htmlspecialchars($old['marca'], ENT_QUOTES, 'UTF-8') ?>"
      required
    >
  </div>

  <div class="col-md-6">
    <label class="form-label">Modelo *</label>
    <input
      type="text"
      name="modelo"
      class="form-control"
      value="<?= htmlspecialchars($old['modelo'], ENT_QUOTES, 'UTF-8') ?>"
      required
    >
  </div>

  <div class="col-12">
    <label class="form-label">Descripción *</label>
    <textarea
      name="descripcion"
      class="form-control"
      rows="3"
      required
    ><?= htmlspecialchars($old['descripcion'], ENT_QUOTES, 'UTF-8') ?></textarea>
  </div>

  <div class="col-md-6">
    <label class="form-label">Precio (€) *</label>
    <input
      type="text"
      name="precio"
      class="form-control"
      placeholder="Ej: 499,99"
      value="<?= htmlspecialchars($old['precio'], ENT_QUOTES, 'UTF-8') ?>"
      required
    >
    <div class="form-text">Puedes usar coma o punto para decimales.</div>
  </div>

  <div class="col-md-6">
    <label class="form-label">Stock *</label>
    <input
      type="number"
      name="stock"
      class="form-control"
      min="0"
      step="1"
      value="<?= htmlspecialchars($old['stock'], ENT_QUOTES, 'UTF-8') ?>"
      required
    >
  </div>

  <div class="col-md-6">
    <label class="form-label">Categoría *</label>
    <select name="categoria_id" class="form-select" required>
      <option value="">-- Selecciona una categoría --</option>
      <?php foreach ($categorias as $cat): ?>
        <?php
          // cogemos el id de la categoría tal y como venga del modelo (puede ser uuid o int)
          $catId = method_exists($cat, 'getId') ? $cat->getId() : ($cat->id ?? null);
        ?>
        <option value="<?= htmlspecialchars((string)$catId, ENT_QUOTES, 'UTF-8') ?>"
          <?= ($old['categoria_id'] !== '' && $old['categoria_id'] == $catId) ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat->nombre ?? '', ENT_QUOTES, 'UTF-8') ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">Imagen (JPEG o PNG) (opcional)</label>
    <input
      type="file"
      name="imagen"
      class="form-control"
      accept="image/jpeg,image/png"
    >
    <div class="form-text">
      Si no subes imagen, se mostrará una imagen por defecto.
    </div>
  </div>

  <div class="col-12">
    <button class="btn btn-success">Guardar</button>
    <a href="index.php" class="btn btn-outline-secondary ms-2">Cancelar</a>
  </div>
</form>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
