<?php

declare(strict_types=1);

// Kebab-case action names
$router->addMatchTypes(['slug' => '[a-z0-9]++(?:-[a-z0-9]++)*']);

// Default routes (do not modify)
$router->map('GET|POST','/',array());
$router->map('GET|POST','',array());

// ADMIN ROUTES

// Route pour la suppression de salle (avec identifiant optionnel dans l'URL)
$router->map('GET|POST', '/admin/delete-room/[i:id]?', [
    'role' => 'admin',
    'action' => 'delete-room',
    'paramsName' => ['id']
]);
$router->map('GET|POST', '/admin/deleteRoom/[i:id]?', [
    'role' => 'admin',
    'action' => 'delete-room',
    'paramsName' => ['id']
]);

// Route par défaut ADMIN
$router->map('GET|POST','/admin/[slug:action]?', [
    'role' => 'admin',
    'action' => NULL,
    'paramsName' => array()
    ]
);

// USER ROUTES
$router->map('GET|POST','/user/[slug:action]?', [
    'role' => 'user',
    'action' => NULL,
    'paramsName' => array()
    ]
);

// VISITOR ROUTES
$router->map('GET|POST','/visit/[slug:action]?', [
    'role' => 'visitor',
    'action' => NULL,
    'paramsName' => array()
    ]
);

?>
