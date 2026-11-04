<?php

declare(strict_types=1);

namespace models\role;

final class Admin
{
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
