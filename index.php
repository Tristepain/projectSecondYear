<?php

require_once("./modeles/user.php");
require_once("./modeles/userGatewayInterface.php");
require_once("./modeles/modelUser.php");
require_once("./DAL/stub/userGatewayStub.php");

/*require("./modeles/user.php");

$newAdherents = [];
$adherents = [];


for($i = 0; $i<10; $i++){
    $newAdherents[] = new User($i,"Jean-Marc".$i, "jean@marc".$i);
}

for($i = 0; $i <3; $i++){
    $adherents[] = new User($i,"Jean-Michel ".$i, "jean@michel".$i, "Utilisateur");
}

$nbNew = count($newAdherents);

$nbMember = count($adherents);

$nbAdherents = $nbNew + $nbMember;

require("./mergePHP/adherentView.php");*/

$model = new ModelUser(new UserGatewayStub());

// Traitement des actions Valider / Refuser
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';

    if ($id !== null && $id !== false) {
        if ($action === 'valider') {
            $model->validate($id);
        } elseif ($action === 'refuser') {
            $model->refuse($id);
        }
    }

    // Post/Redirect/Get : évite le renvoi du formulaire au rafraîchissement
    header('Location: index.php');
    exit;
}

$newAdherents = $model->getPending();
$adherents    = $model->getValidated();

$nbNew       = count($newAdherents);
$nbMember    = count($adherents);
$nbAdherents = $nbNew + $nbMember;

require("./mergePHP/adherentView.php");
?>