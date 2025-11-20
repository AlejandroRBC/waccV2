<?php
// config/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_costumbres');
define('DB_USER', 'root');
define('DB_PASS', ''); // <- Cambia esto
define('BASE_PATH', '/sistema_costumbres_andinas'); // opcional

// Forzar HTTPS y políticas seguras
if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
    // En entorno local puedes comentar esto
    // header("Location: https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]);
}

header("Referrer-Policy: strict-origin-when-cross-origin");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");

?>
