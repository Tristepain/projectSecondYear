<?php

require_once(__DIR__."/vendor/AltoRouter.php");
require_once(__DIR__."/controler/FrontController.php");
require_once(__DIR__."/controler/AdminController.php");



$router = new AltoRouter();

//Calcul de la base path du routeur.

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$altorouterBasePath = $scriptName !== '' ? str_replace('\\', '/', dirname($scriptName)) : '';
$altorouterBasePath = rtrim($altorouterBasePath, '/');
if ($altorouterBasePath === '.' || $altorouterBasePath === '/') {
    $altorouterBasePath = '';
}

$router->setBasePath($altorouterBasePath);

//Déclaration des routes
require_once(__DIR__."/config/routes.php");

$front = new FrontController();

exit(0);
?>