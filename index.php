<?php

require_once __DIR__ . '/modeles/room.php';
session_start();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates/views');
$twig = new \Twig\Environment($loader, [
    'cache' => False,
]);

$controller = new controllers\AdminController();
