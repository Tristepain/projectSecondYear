<?php

declare(strict_types=1);

// BASE_PATH overrides the path computed from the script location
$basePath = getEnvValue('BASE_PATH', false) ?? dirname($_SERVER['SCRIPT_NAME'] ?? '');

// $scriptName correspond à '/index.php' dans notre cas.
$basePath = str_replace('\\', '/', $basePath);


// $scriptName correspond à '/index.php' dans notre cas.
// Dans le cas où le chemin du fichier n'est pas vide, on remplace les \ qui peuvent être présent dans le chemin du dossier (obtenu avec dirname) pour les remplacer par des / pour l'URL
// On créer la variable qui est égal au dossier où est présent index.php et on remplace si il y a des \\ par un / 
// Par exemple dirname("/etc/") va renvoyer '\' sous Windows

$basePath = rtrim($basePath, '/');

// On enleve avec rtrim le / a la fin du BasePath pour eviter d'avoir des URL avec un double / a la fin du BasePath

if ($basePath === '.') {
    $basePath = '';
}

// Si le BasePath est égal à . c'est que celui ci est a la racine du dossier . On souhaite donc le remplacer par un chemin vide. 
// Configure AltoRouter
$router->setBasePath($basePath);

?>
