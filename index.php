<?php

require_once __DIR__ . '/modeles/room.php';
session_start();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates/views');
$twig = new \Twig\Environment($loader, [
    'cache' => false,
]);

// Action par défaut
$action = $_GET['action'] ?? 'goToRoom';

// Vérification des routes : on garde toutes les fonctionnalités de l'équipe !
match ($action) {
    // Gestion de l'inventaire
    'goToInventory',
    'addItem',
    'updateItem',
    'deleteItem',

    // Gestion des salles
    'goToRoom',
    'RemoveSalle',

    'goToAdherents',
    'validateAdherent',
    'removeAdherent' => new controllers\AdminController(),

    // Route inconnue
    default => http_response_code(404),
};