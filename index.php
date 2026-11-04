<?php

use controllers\FrontController;

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates/views');
$twig = new \Twig\Environment($loader, [
    'cache' => false,
]);

$router = new AltoRouter();
$router->setBasePath('/compagnon-billard');

require_once __DIR__ . '/controllers/FrontController.php';
require_once __DIR__ . "/config/routes.php";

$front = new FrontController();

exit(0);
