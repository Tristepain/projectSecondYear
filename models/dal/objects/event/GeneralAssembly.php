<?php

declare(strict_types=1);

namespace models\dal\objects\event;

use models\dal\objects\event\Event;

use DateTimeImmutable;

class GeneralAssembly extends Event
{
    private string $name;
    private int $roomId;

    public function __construct(array $params)
    {
        $this->id           = $params["id"];
        $this->name         = $params["name"];
        $this->startDate    = $params["startDate"];
        $this->duration     = $params["duration"];
        $this->roomId       = $params["roomId"];
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRoomId(): int
    {
        return $this->roomId;
    }

    public function setName(string $name)
    {
        $this->name = $name;
    }

    public function setRoomId(int $roomId)
    {
        $this->roomId = $roomId;
    }
}

?>
