<?php
use App\Services\SessionService;

// Iniciamos la sesión (si no lo estaba ya)
SessionService::start();

// Obtenemos datos de la sesión
$user     = SessionService::getUser();
$isLogged = SessionService::isLoggedIn();
$isAdmin  = SessionService::isAdmin();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Productos CRUD</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <link rel="icon" href="/uploads/iconoSinFondo.png ">
</head>
<body>

  <!-- Barra de navegación -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <img src="/uploads/iconoSinFondo.png" alt="Icono nota musical" width="45" height="40">
      <!-- Enlace a la portada -->
      <a class="navbar-brand" href="index.php">Mis Productos CRUD 2º DAW</a>

      <!-- Botón hamburguesa para móviles -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal"
              aria-controls="navPrincipal" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menú colapsable: enlaces principales -->
      <div class="collapse navbar-collapse" id="navPrincipal">
        <!-- Zona izquierda del menú -->
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Productos</a>
          </li>

          <!-- Nuevo producto SIEMPRE visible -->
          <li class="nav-item">
            <a class="nav-link" href="create.php">Nuevo producto</a>
          </li>
        </ul>

        <!-- Zona derecha: Login / Logout y saludo -->
        <ul class="navbar-nav ms-auto">
          <?php if ($isLogged): ?>
            <li class="nav-item me-2">
              <span class="navbar-text text-white">
                Hola,
                <?= htmlspecialchars($user['username'] ?? 'usuario', ENT_QUOTES, 'UTF-8') ?>
                (<?= htmlspecialchars($user['rol'] ?? '', ENT_QUOTES, 'UTF-8') ?>)
              </span>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="logout.php">Logout</a>
            </li>
          <?php else: ?>
            <li class="nav-item me-2">
              <span class="navbar-text text-white">
                Invitado
              </span>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Login</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contenedor principal: padding vertical agradable por defecto -->
  <main class="container py-4">
