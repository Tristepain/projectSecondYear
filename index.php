<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/Autoload.php';
require_once __DIR__ . '/config/config.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates/views');

$twig = new \Twig\Environment($loader, [
    'cache' => False,
]);

$controller = new controllers\FrontController();

?>
