<?php

declare(strict_types=1);

// BASE_PATH (optional) overrides the path computed from the script location
$basePath = getEnvValue('BASE_PATH', false) ?? dirname($_SERVER['SCRIPT_NAME'] ?? '');

$basePath = str_replace('\\', '/', $basePath);
$basePath = rtrim($basePath, '/');

if ($basePath === '.') {
    $basePath = '';
}

// Configure AltoRouter
$router->setBasePath($basePath);

?>
