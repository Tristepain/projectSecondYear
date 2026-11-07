<?php

namespace Models\Dal\Database\RoomElement;

use Models\Dal\Database\Data;

abstract class RoomElement extends Data{
    private int $xPosition;
    private int $yPosition;
    private int $roomId;

    public function getXPosition(): int
    {
        return $this->xPosition;
    }

    public function getYPosition(): int
    {
        return $this->yPosition;
    }

    public function getRoomId(): int
    {
        return $this->roomId;
    }
}


?>