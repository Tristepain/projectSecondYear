<?php

declare(strict_types=1);

// Path of index.php on this server
$scriptPath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

// Public URL prefix
$basePath = rtrim(getEnvValue('BASE_PATH', false) ?? $scriptPath, '/');

// We use base path only if the request URL contains it, else we use the script path
$router->setBasePath(str_starts_with($_SERVER['REQUEST_URI'], $basePath) ? $basePath : $scriptPath);

?>
