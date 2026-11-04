<?php

declare(strict_types=1);

namespace models\role;

final class User
{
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
