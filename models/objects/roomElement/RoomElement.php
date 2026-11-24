<?php

declare(strict_types=1);

namespace models\objects\roomElement;

use models\objects\Data;

abstract class RoomElement extends Data
{
    private int $roomId;

    public function getRoomId(): int
    {
        return $this->roomId;
    }

    public function setRoomId(int $roomId)
    {
        $this->roomId = $roomId;
    }
}
