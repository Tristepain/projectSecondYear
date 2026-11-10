<?php

declare(strict_types=1);

namespace models\dal\objects;

abstract class Data
{
    private int $id;

    public function getId()
    {
        return $this->id;
    }

    public function setId(int $id)
    {
        $this->id = $id;
    }
}

?>
