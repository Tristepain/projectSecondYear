<?php

require_once(__DIR__."/vendor/AltoRouter.php");
require_once(__DIR__."/controler/FrontController.php");
require_once(__DIR__."/controler/AdminController.php");

$router = new AltoRouter();


//Configuration du basePath de l'AltoRouter
require_once(__DIR__."/config/basePath.php");

//Déclaration des routes
require_once(__DIR__."/config/routes.php");


$front = new FrontController();

exit(0);
?>