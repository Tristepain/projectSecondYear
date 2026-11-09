<?php

declare(strict_types=1);

namespace models\dal\objects\roomElement;

use models\dal\objects\roomElement\RoomElement;

class Schedule extends RoomElement
{
    private int $id;
    private int $dayOfWeek; // Between 0 and 6
    private string $openTime; // Written HH:MM:SS
    private string $closeTime; // Written HH:MM:SS
    private int $roomId;

    public function __construct(array $params)
    {
        $this->id           = $params["id"];
        $this->dayOfWeek    = $params["dayOfWeek"];
        $this->openTime     = $params["openTime"];
        $this->closeTime    = $params["closeTime"];
        $this->roomId       = $params["roomId"];
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getDayOfWeek(): int
    {
        return $this->dayOfWeek;
    }

    public function getOpenTime(): string
    {
        return $this->openTime;
    }

    public function getCloseTime(): string
    {
        return $this->closeTime;
    }

    public function getRoomId(): int
    {
        return $this->roomId;
    }
}

?>
