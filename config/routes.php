<?php

/*$routes["base"] = __DIR__;
$routes["connecterAdmin"] = "admin/connecter";
$routes["deconnecterAdmin"] = "admin/deconnecter";*/


$router->map('GET|POST','/',array());

$router->map('GET|POST','/admin/[a:action]?',function($act)
{
    return [
        'role' => 'admin',
        'action' => $act,
        'param' => array()
    ];

});

$router->map('GET|POST','/admin/[a:action]/[i:id]',function($act)
{
    return [
        'role' => 'admin',
        'action' => $act,
        'param' => array()//tableau id 1  => 1 params[ ]
    ];
});

// $router->map('GET|POST','/',array());
// $router->map('GET|POST','/',array());
// $router->map('GET|POST','/',array());
// $router->map('GET|POST','/',array());
// $router->map('GET|POST','/',array());
?>