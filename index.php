<?php

declare(strict_types=1);

use models\dal\connection\Connection;
use vendor\AltoRouter;
use controllers\FrontController;

require_once(__DIR__ . "/vendor/Autoload.php");
require_once __DIR__  . '/config/config.php';
require_once(__DIR__ . "/config/basePath.php"); // Configuration du basePath de l'AltoRouter
require_once(__DIR__ . "/config/routes.php"); // Déclaration des routes

$router = new AltoRouter();
$front = new FrontController();
$con = new Connection();

$views = ["login" => "views/login.html",
    "profile" => "views/profile.html",
    "signup" => "views/signup.html"
    ];
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/views');

$twig = new \Twig\Environment($loader, ['cache' => False]);

$controller = new controllers\FrontController();

exit(0);

?>
