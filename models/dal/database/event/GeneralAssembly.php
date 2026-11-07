<?php

declare(strict_types=1);

namespace models\dal\database;

use models\dal\database\event\Event;
use DateTimeImmutable;

class GeneralAssembly extends Event
{
    private int $id;
    private string $name;
    private DateTimeImmutable $startDate;
    private int $duration;
    private int $roomId;

    /*public function __construct(
        int $id,
        string $name,
        DateTimeImmutable $startDate,
        int $duration,
        int $roomId
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->startDate = $startDate;
        $this->duration = $duration;
        $this->roomId = $roomId;
    }*/


    public function __construct( array $params
    ) {
        $this->id           = $params["id"];
        $this->name         = $params["name"];
        $this->startDate    = $params["startDate"];
        $this->duration     = $params["duration"];
        $this->roomId       = $params["roomId"];
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getStartDate(): DateTimeImmutable
    {
        return $this->startDate;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }

    public function getRoomId(): int
    {
        return $this->roomId;
    }
}
