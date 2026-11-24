<?php

declare(strict_types=1);

/**
 * Redirect the browser to an action of the application, then stop the script.
 *
 * @param string $controller The controller segment of the URL.
 * @param string $action The action segment of the URL; an empty string redirects to the application root.
 */
function redirectTo(string $controller = '', string $action = ''): never
{
    global $basePath;

    $location = $action === ''
        ? $basePath . '/'
        : $basePath . '/' . $controller . '/' . $action;

    header('Location: ' . $location);
    exit;
}

// Path of index.php on this server
$scriptPath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

// Public URL prefix
$basePath = rtrim(getEnvValue('BASE_PATH', false) ?? $scriptPath, '/');

// We use base path only if the request URL contains it, else we use the script path
$router->setBasePath(str_starts_with($_SERVER['REQUEST_URI'], $basePath) ? $basePath : $scriptPath);
