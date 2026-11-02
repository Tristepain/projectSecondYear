<?php

declare(strict_types=1);

$env = parse_ini_file(__DIR__ . '/../.env', false, INI_SCANNER_RAW);

if ($env === false) {
    die('File .env not found');
}

// Path
$basePath = $env["BASE_PATH"];

// Database
$dsn = $env['DB_HOST'];
$login = $env['DB_LOGIN'];
$password = $env['DB_PASSWORD'];

?>
