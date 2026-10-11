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
    'goToInventory' => $controller->gotoInventoy(),
    'addItems' => $controller->addItems(),
    'deleteItem' => $controller->deleteItem(),
    default => http_response_code(404),
};
