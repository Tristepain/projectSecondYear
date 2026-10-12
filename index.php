<?php

require_once("./model/user.php");
require_once("./model/userGatewayInterface.php");
require_once("./model/modelUser.php");
require_once("./dal/stub/userGatewayStub.php");

/*
require("./model/user.php");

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

require("./view/test/adherentView.php");
*/

$model = new ModelUser(new UserGatewayStub());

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

    header('Location: index.php');
    exit;
}

$newAdherents = $model->getPending();
$adherents    = $model->getValidated();

$nbNew       = count($newAdherents);
$nbMember    = count($adherents);
$nbAdherents = $nbNew + $nbMember;

require("./view/test/adherentView.php");
?>
