<?php

require(__DIR__."vendor/AltoRouter");



$router = new AltoRouter();

$router->setBasePath(__DIR__);

require(__DIR__."config/routes.php");







?>