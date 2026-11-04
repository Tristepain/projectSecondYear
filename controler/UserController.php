<?php

class UserController{
    //ATTENTION: Classe de démo, elle ne sert que de démonstration du frontController!

    public static function getActions() {
        return [
            "voirUser",
            "deconnecter"
            ];
    } 

    public function  __construct(){
        global $action, $params;

        $controName = "User";
        switch($action){
            case "voirUser":
                $action = $controName."__".$action;
                require(__DIR__."/../viewDemo.php");
                break;

            case "deconnecter":
                $action = $controName."__".$action;
                require(__DIR__."/../viewDemo.php");
                break;

            default:
                $allactions = $this->getActions();
                $action = $controName."__voirUser/";
                require(__DIR__."/../viewDemo.php");
                break;
        }
        
    }
}
?>