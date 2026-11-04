<?php 

class MdlAdmin {

    public function __construct() {
    }

    public function idAdmin(){
        return true;
    }

    public function deconnection()
    {
        session_destroy();
    }
}

?>