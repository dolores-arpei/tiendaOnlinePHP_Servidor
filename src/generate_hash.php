<?php

// generate_hash.php
// Script sencillo para generar el hash bcrypt de una contraseña.

$plainPassword = 'test1'; // <-- aquí pones la contraseña que quieras

$hash = password_hash($plainPassword, PASSWORD_BCRYPT);

echo '<p>Contraseña en texto plano: <strong>' . htmlspecialchars($plainPassword, ENT_QUOTES, 'UTF-8') . '</strong></p>';
echo '<p>Hash para guardar en la BD:</p>';
echo '<pre>' . htmlspecialchars($hash, ENT_QUOTES, 'UTF-8') . '</pre>';
