<?php

declare(strict_types=1);

// Kebab-case action names, e.g. "view-members"
$router->addMatchTypes(['slug' => '[a-z0-9]++(?:-[a-z0-9]++)*']);

// Default routes: DO NOT MODIFY
$router->map('GET|POST','/',array());
$router->map('GET|POST','',array());

//* ADMIN ROUTES *//

// Default category route, KEEP IT LAST IN THE CATEGORY
$router->map('GET|POST','/admin/[slug:action]?', [
    'role' => 'admin',
    'action' => NULL,
    'paramsName' => array()
    ]
);

/* To avoid, pseudo-example
$router->map('GET|POST','/admin/actionName/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'admin',
        'action' => 'actionName',
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);
*/

//* USER ROUTES *//

// Default category route, KEEP IT LAST IN THE CATEGORY
$router->map('GET|POST','/user/[slug:action]?', [
    'role' => 'user',
    'action' => NULL,
    'paramsName' => array()
    ]
);

/* To avoid, pseudo-example
$router->map('GET|POST','/user/actionName/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'user',
        'action' => 'actionName',
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);
*/

//* VISITOR ROUTES *//

// Default category route, KEEP IT LAST IN THE CATEGORY
$router->map('GET|POST','/visit/[slug:action]?', [
    'role' => 'visitor',
    'action' => NULL,
    'paramsName' => array()
    ]
);

/* To avoid, pseudo-example
$router->map('GET|POST','/visit/actionName/[a:parameter1]?/[a:parameter2]?/[a:parameter3]?/[a:parameter4]?',[
        'role' => 'visitor',
        'action' => 'actionName',
        'paramsName' => ["parameter1","parameter2","parameter3","parameter4"]
    ]
);
*/

?>
