<?php
// Satu sumber kredensial untuk area admin dan customer API.
$localConfig = __DIR__ . '/local.php';
if (is_file($localConfig)) {
    require $localConfig;
}
$host = $host ?? (getenv('YI_DB_HOST') ?: '127.0.0.1');
$database = $database ?? (getenv('YI_DB_NAME') ?: 'yi_cakes');
$username = $username ?? (getenv('YI_DB_USER') ?: 'root');
$password = $password ?? (getenv('YI_DB_PASS') ?: '');
