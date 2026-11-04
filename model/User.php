<?php

class User{
    
    //ATTENTION: Classe de démo, elle ne sert que de démonstration du frontControler!

    public function __construct(){

    }

    #TEMPORAIRE
    public static function isUser(){
        return true;
    }

    public function deconnection()
    {
        session_destroy();
    }
}

?>