<?php

/*$routes["base"] = __DIR__;
$routes["connecterAdmin"] = "admin/connecter";
$routes["deconnecterAdmin"] = "admin/deconnecter";*/

//Routes par défaut : NE PAS TOUCHER SVP
$router->map('GET|POST','/',array());
$router->map('GET|POST','',array());

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


//* ROUTES ADMIN *//
$router->map('GET|POST','/admin/deconnecter', [
    'role' => 'admin',          //role nécessaire pour utiler la route
    'action' => "deconnecter",  //nom de l'action
    'paramsName' => array()     //Nom des paramètres à extraire, ici aucun, voir routes par défaut de la catégorie comme exemple
    ]
);












//Routes par défaut, LAISSER EN DERNIER DE LA CATEGORIE
$router->map('GET|POST','/admin/[a:action]?', [
    'role' => 'admin',
    'action' => NULL,
    'paramsName' => array()
    ]
);

$router->map('GET|POST','/admin/[a:action]?/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'admin',
        'action' => NULL,
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


//* ROUTES USER *//
$router->map('GET|POST','/user/deconnecter', [
    'role' => 'user',           
    'action' => "deconnecter", 
    'paramsName' => array()    
    ]
);











//Routes par défaut, LAISSER EN DERNIER DE LA CATEGORIE
$router->map('GET|POST','/user/[a:action]?', [
    'role' => 'user',
    'action' => NULL,
    'paramsName' => array()
    ]
);

$router->map('GET|POST','/user/[a:action]?/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'user',
        'action' => NULL,
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


//* ROUTES VISITEUR *//











//Routes par défaut, LAISSER EN DERNIER DE LA CATEGORIE
$router->map('GET|POST','/visit/[a:action]?', [
    'role' => 'visitor',
    'action' => NULL,
    'paramsName' => array()
    ]
);

$router->map('GET|POST','/visit/[a:action]?/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'visitor',
        'action' => NULL,
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);

?>