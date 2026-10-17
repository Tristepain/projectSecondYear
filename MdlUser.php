<?php 

class MdlUser {

    public function __construct() {
    }

    public function idUser(){
        return true;
    }

    public function deconnection()
    {
        session_destroy();
    }
}

?>