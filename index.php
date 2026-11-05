<?php

declare(strict_types=1);


require_once(__DIR__."/vendor/Autoload.php");
use vendor\AltoRouter;
use controllers\FrontController;


require_once __DIR__ . '/config/config.php';

//Configuration du basePath de l'AltoRouter
require_once(__DIR__."/config/basePath.php");

//Déclaration des routes
require_once(__DIR__."/config/routes.php");


$router = new AltoRouter();
$front = new FrontController();


$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates/views');

$twig = new \Twig\Environment($loader, [
    'cache' => False,
]);

$controller = new controllers\FrontController();

exit(0);
?>
