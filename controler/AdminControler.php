<?php

class AdminControler{
    //ATTENTION: Classe de démo, elle ne sert que de démonstration du frontControler!

    public static function getActions() {
        return [
            "supprimerUser",
            "ajouterUser",
            "voirUser",
            "deconnecter"
            ];
    } 

    public function  __construct(){
        global $action;

        //echo "$action<br/>";
        $controName = "ADMIN";
        switch($action){
            case "voirUser":
                $action = $controName."__".$action;
                require(__DIR__."/../viewDemo.php");
                break;

            case "deconnecter":
                $action = $controName."__".$action;
                require(__DIR__."/../viewDemo.php");
                break;

             case "supprimerUser":
                $action = $controName."__".$action;
                require(__DIR__."/../viewDemo.php");
                break;

             case "ajouterUser":
                $action = $controName."__".$action;
                require(__DIR__."/../viewDemo.php");
                break;

            default:
                $action = $controName."__voirUser/";
                require(__DIR__."/../viewDemo.php");
                break;
        }
        
    }
}
?>