<?php

declare(strict_types=1);

namespace models\dal\database\roomElement;

use models\dal\database\roomElement\RoomElement;

class Schedule extends RoomElement
{
    private int $id;
    private int $dayOfWeek; // Between 0 and 6
    private string $openTime; // Writen HH:MM:SS
    private string $closeTime; // Writen HH:MM:SS
    private int $roomId;

    /*public function __construct(
        int $id,
        int $dayOfWeek,
        string $openTime,
        string $closeTime,
        int $roomId
    ) {
        $this->id = $id;
        $this->dayOfWeek = $dayOfWeek;
        $this->openTime = $openTime;
        $this->closeTime = $closeTime;
        $this->roomId = $roomId;
    }*/

    public function __construct(
        array $params
    ) {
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
