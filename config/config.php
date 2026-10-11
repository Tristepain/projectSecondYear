<?php

$env = parse_ini_file(__DIR__ . '/../.env', false, INI_SCANNER_RAW);
if ($env === false) {
    die('Fichier .env introuvable ou illisible');
}

$dsn = $env['DB_HOST'];
$login = $env['DB_LOGIN'];
$password = $env['DB_PASSWORD'];
