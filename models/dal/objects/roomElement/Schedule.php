<?php

declare(strict_types=1);

namespace models\dal\objects\roomElement;

use models\dal\objects\roomElement\RoomElement;

class Schedule extends RoomElement
{
    private int $dayOfWeek; // Between 0 and 6
    private string $openTime; // Writen HH:MM:SS
    private string $closeTime; // Writen HH:MM:SS

    public function __construct(array $params)
    {
        $this->id           = $params["id"];
        $this->dayOfWeek    = $params["dayOfWeek"];
        $this->openTime     = $params["openTime"];
        $this->closeTime    = $params["closeTime"];
        $this->roomId       = $params["roomId"];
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

    public function setDayOfWeek(int $dayOfWeek)
    {
        $this->dayOfWeek = $dayOfWeek;
    }

    public function setOpenTime(string $openTime)
    {
        $this->openTime = $openTime;
    }

    public function setCloseTime(string $closeTime)
    {
        $this->closeTime = $closeTime;
    }
}

?>
