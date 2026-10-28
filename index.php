<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates/views');
$twig = new \Twig\Environment($loader, [
    'cache' => False,
]);

$controller = new controllers\AdminController();

$action = $_GET['action'] ?? 'goToInventory';

match ($action) {
    'goToInventory' => $controller->goToInventory(),
    'addItem' => $controller->addItem(),
    'updateItem' => $controller->updateItem(),
    'deleteItem' => $controller->deleteItem(),

    // Gestion des salles (Victor)
    'goToRoom' => $controller->goToRoom(),
    'RemoveSalle' => $controller->RemoveSalle(),

    // Gestion des adhérents (Victor)
    'goToAdherents' => $controller->goToAdherents(),
    'validateAdherent' => $controller->validateAdherent(),
    'removeAdherent' => $controller->removeAdherent(),

    default => http_response_code(404),
};
