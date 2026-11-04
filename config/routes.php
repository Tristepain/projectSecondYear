<?php

//Routes par défaut : NE PAS TOUCHER SVP
$router->map('GET|POST','/',array());
$router->map('GET|POST','',array());

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


//* ROUTES ADMIN *//







//Routes par défaut, LAISSER EN DERNIER DE LA CATEGORIE
$router->map('GET|POST','/admin/[a:action]?', [
    'role' => 'admin',
    'action' => NULL,
    'paramsName' => array()
    ]
);

/* A éviter d'utiliser, pseudo-exemple
$router->map('GET|POST','/admin/nomAction/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'admin',
        'action' => nomAction,
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);
*/

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


//* ROUTES USER *//






//Routes par défaut, LAISSER EN DERNIER DE LA CATEGORIE
$router->map('GET|POST','/user/[a:action]?', [
    'role' => 'user',
    'action' => NULL,
    'paramsName' => array()
    ]
);

/* A éviter d'utiliser, pseudo-exemple
$router->map('GET|POST','/admin/nomAction/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'admin',
        'action' => nomAction,
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);
*/

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


//* ROUTES VISITEUR *//









//Routes par défaut, LAISSER EN DERNIER DE LA CATEGORIE
$router->map('GET|POST','/visit/[a:action]?', [
    'role' => 'visitor',
    'action' => NULL,
    'paramsName' => array()
    ]
);

/* A éviter d'utiliser, pseudo-exemple
$router->map('GET|POST','/admin/nomAction/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'admin',
        'action' => nomAction,
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);
*/

?>