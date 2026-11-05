<?php

//Calcul de la base path du routeur.
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$altorouterBasePath = $scriptName !== '' ? str_replace('\\', '/', dirname($scriptName)) : '';
$altorouterBasePath = rtrim($altorouterBasePath, '/');
if ($altorouterBasePath === '.' || $altorouterBasePath === '/') {
    $altorouterBasePath = '';
}

// L[4] - Dans ce cas la $scriptName correspond à '/index.php' dans notre cas.
// L[5] - Dans le cas où le chemin du fichier n'est pas vide, on remplace les \ qui peuvent être présent dans le chemin du dossier (obtenu avec dirname) pour les remplacer par des / pour l'URL.
// L[5] - On créer la variable qui est égal au dossier où est présent index.php et on remplace si il y a des \\ par un /.
// L[5] - Par exemple dirname("/etc/") va renvoyer '\' sous Windows.
// L[6] - On enleve avec rtrim le / a la fin du BasePath pour eviter d'avoir des URL avec un double / a la fin du BasePath.
// L[7/8] - Si le BasPath est égal à . ou / c'est que celui ci est a la racine du dossier . On souhaite donc le remplacer par un chemin vide. 

$router->setBasePath($altorouterBasePath);

?>
