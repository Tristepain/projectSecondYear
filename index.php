<?php

require_once(__DIR__."/vendor/AltoRouter.php");
require_once(__DIR__."/controler/FrontControler.php");
require_once(__DIR__."/controler/AdminControler.php");

$router = new AltoRouter();

$altorouterBasePath = '';
$uriParts = explode('/',$_SERVER['REQUEST_URI']);
$dirParts = explode( DIRECTORY_SEPARATOR , __DIR__ );
foreach( $uriParts as $part){
    if( trim($part) !== ''  ){
        if( in_array($part, $dirParts))
        $altorouterBasePath = $altorouterBasePath.'/'.$part;
    }
}

$router->setBasePath($altorouterBasePath);
/*
echo $_SERVER['REQUEST_URI']."<br/>" ;
echo $altorouterBasePath."<br/>" ;
echo __DIR__."<br/>";
echo PHP_OS_FAMILY." ".DIRECTORY_SEPARATOR."<br/>";
die;*/

require_once(__DIR__."/config/routes.php");

//$controName="test";
//$action="testAction";
//require("viewDemo.php");
//echo "hi1";

//$contro = new AdminControler();

$front = new FrontControler();





?>