<?php

global $router;

//Routes par défaut : NE PAS TOUCHER SVP
$router->map('GET|POST','/',array());
$router->map('GET|POST','',array());

// Routes Admin

// Routes inventaire
$router->map('GET', '/admin/inventory', [
    'role' => 'admin',
    'action' => 'goToInventory',
    'paramsName' => array()
]);

$router->map('POST', '/admin/inventory/add', [
    'role' => 'admin',
    'action' => 'addItem',
    'paramsName' => array()
]);

$router->map('POST', '/admin/inventory/update/[i:id]', [
    'role' => 'admin',
    'action' => 'updateItem',
    'paramsName' => array("id")
]);

$router->map('GET', '/admin/inventory/delete/[i:id]', [
    'role' => 'admin',
    'action' => 'deleteItem',
    'paramsName' => array("id")
]);

// Routes rooms
$router->map('GET', '/admin/rooms', [
    'role' => 'admin',
    'action' => 'goToRoom',
    'paramsName' => array()
]);

// Routes reports
$router->map('GET', '/admin/reports', [
    'role' => 'admin',
    'action' => 'goToSignalements',
    'paramsName' => array()
]);

$router->map('GET', '/admin/reports/update/[i:id]/[a:state]', [
    'role' => 'admin',
    'action' => 'changeReportState',
    'paramsName' => array("id", "state")
]);

// Routes adherents
$router->map('GET', '/admin/adherents', [
    'role' => 'admin',
    'action' => 'goToAdherents',
    'paramsName' => array()
]);

$router->map('GET', '/admin/adherents/validate/[i:id]', [
    'role' => 'admin',
    'action' => 'validateAdherent',
    'paramsName' => array("id")
]);

$router->map('GET', '/admin/adherents/reject/[i:id]', [
    'role' => 'admin',
    'action' => 'removeAdherent',
    'paramsName' => array("id")
]);

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


//* ROUTES ADMIN *//

//route action deconnecter
$router->map('GET|POST','/admin/deconnecter', [
    'role' => 'admin',          //role nécessaire pour utiler la route
    'action' => "deconnecter",  //nom de l'action
    'paramsName' => array()     //Nom des paramètres à extraire, ici aucun, voir routes par défaut de la catégorie comme exemple
    ]
);


//route action voirUser
$router->map('GET|POST','/admin/voirUser/[i:id]?', [
    'role' => 'admin',          //role nécessaire pour utiler la route
    'action' => "deconnecter",  //nom de l'action
    'paramsName' => array("id")     //Nom des paramètres à extraire, ici aucun, voir routes par défaut de la catégorie comme exemple
    ]
);

//route action demoAction1 : 2 var
$router->map('GET','/admin/demoAction1/[a:parameter1]?/[a:parameter2]?',[
        'role' => 'admin',
        'action' => "demoAction1",
        'paramsName' => ["parameter1","parameter2"]
    ]
);

//route action demoAction1 : 4 var
$router->map('GET','/admin/demoAction1/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'admin',
        'action' => "demoAction1",
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);

//route action demoAction2Num
$router->map('GET','/admin/demoAction2Num/[i:param1]/[i:param2]',[
        'role' => 'admin',
        'action' => "demoAction2Num",
        'paramsName' => ["param1","param2"]
    ]
);


//route erreur demoAction2Num : manque 2 params
$router->map('GET','/admin/demoAction2Num/',[
        "error" => array("Il manque les deux paramètres.")
    ]
);

//route erreur demoAction2Var : manque second param
$router->map('GET','/admin/demoAction2Num/[i:param1]',[
        "error" => array("Il manque le second paramètre.")
    ]
);

//route erreur demoAction2Var : manque second param + param 1 invalide
$router->map('GET','/admin/demoAction2Num/[a:param1]',[
        "error" => array("Le premier paramètre n'est pas un nombre.","Il manque le second paramètre.")
    ]
);

//route erreur demoAction2Var : param 2 invalide
$router->map('GET','/admin/demoAction2Num/[i:param1]/[a:param2]',[
        "error" => array("Le deuxième paramètre n'est pas un nombre.")
    ]
);

//route erreur demoAction2Var : param 1 invalide
$router->map('GET','/admin/demoAction2Num/[a:param1]/[i:param2]',[
        "error" => array("Le premier paramètre n'est pas un nombre.")
    ]
);

//route erreur demoAction2Var : params 1&2 invalides
$router->map('GET','/admin/demoAction2Num/[a:param1]/[a:param2]',[
        "error" => array("Le premier paramètre n'est pas un nombre.","Le deuxième paramètre n'est pas un nombre.")
    ]
);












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
