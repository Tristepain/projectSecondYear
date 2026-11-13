<?php

declare(strict_types=1);

use controllers\FrontController;
use models\dal\connection\Connection;

$rootPath = dirname(__DIR__);

try {
    if (!is_file($rootPath . '/vendor/autoload.php')) {
        throw new RuntimeException('Dependencies are missing');
    }

    require_once($rootPath . '/vendor/autoload.php'); // Composer autoloader (PSR-4)
    require_once($rootPath . '/config/config.php'); // Environment and database configuration

    Connection::configure("pgsql:host=$dbHost;port=$dbPort;dbname=$dbName", $dbUser, $dbPassword);

    $router = new AltoRouter();

    require_once($rootPath . '/config/basePath.php'); // AltoRouter base path configuration
    require_once($rootPath . '/config/routes.php'); // Route definitions

    $loader = new \Twig\Loader\FilesystemLoader($rootPath . '/views');

    $twig = new \Twig\Environment($loader, ['cache' => false]);
    $twig->addGlobal('basePath', $basePath);

    $frontController = new FrontController();

} catch(\Throwable $e) {
    var_dump($e->getMessage(), $e->getFile(), $e->getLine());
    die();
    http_response_code(500);
    error_log(sprintf('%s: %s in %s:%d', $e::class, $e->getMessage(), $e->getFile(), $e->getLine()));
    $errors = ["Internal server error"];
    require($rootPath . '/views/error.php');
    exit;
}

?>
