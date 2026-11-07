<?php

declare(strict_types=1);

// Calculate the router base path
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

$basePath = str_replace('\\', '/', dirname($scriptName));
$basePath = rtrim($basePath, '/');

if ($basePath === '.' || $basePath === '/') {
    $basePath = '';
}

// Configure AltoRouter
$router->setBasePath($basePath);


?>
