<?php
// check_hash.php
// Comprueba qué contraseña en la lista coincide con un hash bcrypt usando password_verify.

// --- CONFIGURACIÓN ---
// Pega aquí el hash que quieres comprobar (o pásalo por GET/CLI).
$hash = '$2a$10$Pd1yyq2NowcsDf4Cpf/ZXObYFkcycswqHAqBndE1wWJvYwRxlb.Pu';

// Lista de contraseñas candidatas (añade las que quieras)
$candidates = [
    'Admin1',
    'User1234',
    'test1234',
    // puedes añadir más aquí, por ejemplo: 'miPassDePrueba'
];

// Si se pasa un hash por GET (?hash=...), lo usamos
if (isset($_GET['hash']) && strlen($_GET['hash']) > 0) {
    $hash = $_GET['hash'];
}

// Si se pasan candidatos por GET (?c1=...&c2=...), sustituimos la lista
if (isset($_GET['c1'])) {
    $candidates = [];
    $i = 1;
    while (isset($_GET['c'.$i])) {
        $candidates[] = $_GET['c'.$i];
        $i++;
    }
}

// Si se ejecuta por CLI, permite pasar hash y candidatos:
// php check_hash.php hash candidate1 candidate2 ...
if (php_sapi_name() === 'cli' && isset($argv) && count($argv) > 1) {
    // si se pasan args, el primero es el hash, el resto candidatos
    if (count($argv) >= 2) {
        $hash = $argv[1];
    }
    if (count($argv) >= 3) {
        $candidates = array_slice($argv, 2);
    }
    // función principal para CLI
    $found = false;
    foreach ($candidates as $pwd) {
        if (password_verify($pwd, $hash)) {
            echo "✅ Coincide: '$pwd'\n";
            $found = true;
        } else {
            echo "✖ '$pwd' no coincide\n";
        }
    }
    if (!$found) echo "🔎 No se encontró coincidencia entre los candidatos.\n";
    exit;
}

// Si llegamos aquí, asumimos ejecución vía navegador — imprimimos HTML simple
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Comprobar hash bcrypt</title>
</head>
<body>
<h2>Comprobador de hash bcrypt</h2>
<p><strong>Hash a comprobar:</strong> <code><?php echo htmlspecialchars($hash); ?></code></p>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>Candidato</th><th>Resultado</th></tr>
    <?php
    $found = false;
    foreach ($candidates as $pwd) {
        $ok = password_verify($pwd, $hash);
        echo '<tr><td>'.htmlspecialchars($pwd).'</td><td>'.($ok ? '✅ Coincide' : '✖ No coincide').'</td></tr>';
        if ($ok) $found = true;
    }
    ?>
</table>
<?php if (!$found): ?>
    <p style="color:darkred;">No se encontró coincidencia entre los candidatos. Añade más candidatos por GET o por CLI.</p>
<?php else: ?>
    <p style="color:green;">Se encontró al menos una contraseña coincidente arriba.</p>
<?php endif; ?>

<hr>
<h4>Instrucciones rápidas</h4>
<ul>
    <li>Por navegador: abre <code>http://localhost/productos-php/check_hash.php</code>.</li>
    <li>Para probar otro hash: <code>http://localhost/productos-php/check_hash.php?hash=TU_HASH_AQUI</code></li>
    <li>Para pasar candidatos por URL: <code>?c1=Admin1&c2=otra&c3=mas</code>.</li>
    <li>Por CLI (desde la carpeta del proyecto):</li>
</ul>
<pre>php check_hash.php '$2a$12$3Q4.UZ...' Admin1 User1234 test1234</pre>

</body>
</html>