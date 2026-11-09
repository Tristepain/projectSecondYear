<?php

declare(strict_types=1);


use models\dal\connection\Connection;
use vendor\AltoRouter;
use vendor\Autoload;
use controllers\FrontController;

$errors = [];

try {
    require_once(__DIR__ . '/vendor/Autoload.php'); // Autoloader

    Autoload::charge();
    $router = new AltoRouter();
    $front = new FrontController();
    $con = new Connection();

    $views = ["login" => "views/login.html",
    "profile" => "views/profile.html",
    "signup" => "views/signup.html"
    ];
    $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/views');

    require_once(__DIR__ . '/config/basePath.php'); // AltoRouter base path configuration
    require_once(__DIR__ . '/config/routes.php'); // Route definitions
    require_once __DIR__  . '/config/config.php'; // Database configuration

    $frontController = new FrontController();

    $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/views');

    $twig = new \Twig\Environment($loader, ['cache' => false]);

} catch(Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    $errors[] = "Internal server error";
    require(__DIR__ . '/views/error.html');
    exit;
}


?>
