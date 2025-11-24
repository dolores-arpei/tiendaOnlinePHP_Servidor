<?php
// Autoload de Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Services\SessionService;
use App\Services\UsersService;

// 1. Iniciar la sesión
SessionService::start();

// 2. Si ya está logueado, lo mandamos al índice
if (SessionService::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

// 3. Variables para la vista
$error    = '';
$username = '';

// 4. Si venimos del formulario (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger y limpiar datos
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // 4.1. Validación básica
    if ($username === '' || $password === '') {
        $error = 'Debes introducir usuario y contraseña.';
    } else {
        // 4.2. Intentar autenticar al usuario
        $usersService = new UsersService();

        try {
            $user = $usersService->authenticate($username, $password);
            // Si llegamos aquí, login correcto

            // Sacamos los roles del usuario (array desde user_roles)
            $roles = $user->roles; // gracias a __get() de User

            // --- BLOQUE NUEVO: detectar admin respetando mayúsculas ---
            $rolesNorm = array_map('strtoupper', $roles);
            $esAdmin   = in_array('ADMIN', $rolesNorm, true)
                      || in_array('ROLE_ADMIN', $rolesNorm, true);
            $rolPrincipal = $esAdmin ? 'admin' : 'user';
            // -----------------------------------------------------------

            // Guardar usuario en la sesión (lo que necesites usar luego)
            SessionService::setUser([
                'id'       => $user->getId(),
                'username' => $user->username,
                'nombre'   => $user->nombre,
                'email'    => $user->email,
                'rol'      => $rolPrincipal,
                'roles'    => $roles,
            ]);

            // Mensaje flash de éxito
            SessionService::setFlash('Has iniciado sesión correctamente.');

            // Redirigir a portada (index)
            header('Location: index.php');
            exit;

        } catch (\Exception $e) {
            // La authenticate() lanza excepción si usuario/contraseña no son correctos
            $error = $e->getMessage(); // "Usuario o contraseña incorrectos"
        }
    }
}

// 5. Mostrar la vista (formulario de login)
include __DIR__ . '/views/layout/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <h1 class="mb-4">Login</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username:</label>
                <input
                    type="text"
                    name="username"
                    id="username"
                    class="form-control"
                    value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                >
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
