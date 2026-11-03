<?php

require_once(__DIR__."/vendor/AltoRouter.php");
require_once(__DIR__."/controler/FrontController.php");
require_once(__DIR__."/controler/AdminController.php");



$router = new AltoRouter();

//Calcul de la base path du routeur.
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
// Dans ce cas la $scriptName correspond à '/index.php' dans notre cas.
$altorouterBasePath = $scriptName !== '' ? str_replace('\\', '/', dirname($scriptName)) : '';
// Dans le cas où le chemin du fichier n'est pas vide, on remplace les \ qui peuvent être présent dans le chemin du dossier (obtenu avec dirname) pour les remplacer par des / pour l'URL
// On créer la variable qui est égal au dossier où est présent index.php et on remplace si il y a des \\ par un / 
// Par exemple dirname("/etc/") va renvoyer '\' sous Windows
$altorouterBasePath = rtrim($altorouterBasePath, '/');
// On enleve avec rtrim le / a la fin du BasePath pour eviter d'avoir des URL avec un double / a la fin du BasePath
if ($altorouterBasePath === '.' || $altorouterBasePath === '/') {
    $altorouterBasePath = '';
}
// Si le BasPath est égal à . ou / c'est que celui ci est a la racine du dossier . On souhaite donc le remplacer par un chemin vide. 


$router->setBasePath($altorouterBasePath);

//Déclaration des routes
require_once(__DIR__."/config/routes.php");

$front = new FrontController();

exit(0);
?>