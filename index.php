<?php

require_once(__DIR__."/vendor/AltoRouter.php");
require_once(__DIR__."/controler/FrontController.php");
require_once(__DIR__."/controler/AdminController.php");

$router = new AltoRouter();

//Calcul de la base path du routeur par la différence
$altorouterBasePath = '';
$uriParts = explode('/',$_SERVER['REQUEST_URI']);
$dirParts = explode( '/' , $_SERVER["PHP_SELF"]);
foreach( $uriParts as $part){
    if( trim($part) !== ''  ){
        if( in_array($part, $dirParts))
        $altorouterBasePath = $altorouterBasePath.'/'.$part;
    }
}

$router->setBasePath($altorouterBasePath);

//Déclaration des routes
require_once(__DIR__."/config/routes.php");


$front = new FrontController();




exit(0);
?>