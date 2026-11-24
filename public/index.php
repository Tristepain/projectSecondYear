<?php

declare(strict_types=1);

use controllers\FrontController;
use models\connection\Connection;

$rootPath = dirname(__DIR__);

try {
    if (!is_file($rootPath . '/vendor/autoload.php')) {
        throw new RuntimeException('Dependencies are missing');
    }

    require_once $rootPath . '/vendor/autoload.php'; // PSR-4 autoloader
    require_once $rootPath . '/config/config.php'; // Environment and database configuration

    Connection::configure("pgsql:host=$dbHost;port=$dbPort;dbname=$dbName", $dbUser, $dbPassword);

    $router = new AltoRouter();

    require_once $rootPath . '/config/basePath.php'; // Base path configuration
    require_once $rootPath . '/config/routes.php'; // Route definitions
    require_once $rootPath . '/config/email.php'; // Email

    $loader = new \Twig\Loader\FilesystemLoader($rootPath . '/views');

    $twig = new \Twig\Environment($loader, ['cache' => false]);
    $twig->addGlobal('basePath', $basePath);

    $frontController = new FrontController();

} catch(\Throwable $e) {
    if (!headers_sent()) {
        http_response_code(500);
    }

    error_log(sprintf(
        '%s: %s in %s:%d',
        $e::class,
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
    ));

    $statusCode = http_response_code();
    $message = "Internal server error";
    $basePath = $basePath ?? '';
    require $rootPath . '/views/error.php';
    exit;
}
