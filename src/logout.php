<?php
// Autoload de Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\SessionService;

// 1. Iniciar sesión por si acaso
SessionService::start();

// 2. Cerrar la sesión
SessionService::logout();

// 3. Mensaje opcional
SessionService::start(); // para volver a usar la sesión
SessionService::setFlash('Has cerrado sesión.');

// 4. Redirigir a la portada (index)
header('Location: index.php');
exit;
