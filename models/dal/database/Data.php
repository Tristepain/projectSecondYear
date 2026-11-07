<?php

namespace models\dal\database;

abstract class Data{
    private int $id;

    public function getId(){
        return $this->id;
    }
}



?>