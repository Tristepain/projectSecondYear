<?php

namespace Models\Dal\Database;

abstract class Data{
    private int $id;

    public function getId(){
        return $this->id;
    }
}



?>