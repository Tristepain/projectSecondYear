<?php

class VisitorController{
    //ATTENTION: Classe de démo, elle ne sert que de démonstration du frontController!

    public static function getActions() {
        return [
            "voirUser",
            "connecter"
            ];
    } 

    public function  __construct(){
        global $action, $params;

        $controName = "VISITOR";
        switch($action){
            case "voirUser":
                $action = $controName."__".$action;
                require(__DIR__."/../viewDemo.php");
                break;

            case "connecter":
                $action = $controName."__".$action;
                require(__DIR__."/../viewDemo.php");
                break;

            default:
                $allactions = $this->getActions();
                $action = $controName."__connecter/";
                require(__DIR__."/../viewDemo.php");
                break;
        }
        
    }
}
?>