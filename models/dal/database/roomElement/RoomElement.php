<?php

namespace models\dal\database\roomElement;

use models\dal\database\Data;

abstract class RoomElement extends Data{
    private int $roomId;

    public function getRoomId(): int
    {
        return $this->roomId;
    }
}


?>