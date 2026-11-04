<?php

class Admin{

    //ATTENTION: Classe de démo, elle ne sert que de démonstration du frontControler!

    public function __construct(){

    }

    #TEMPORAIRE
    public static function isAdmin(){
        return true;
    }

    public function deconnection()
    {
        session_destroy();
    }
}

?>