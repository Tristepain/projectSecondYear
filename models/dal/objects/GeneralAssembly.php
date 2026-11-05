<?php

declare(strict_types=1);

namespace models\dal\objects;

class GeneralAssembly
{
    private int $id;
    private string $name;
    private DateTimeImmutable $startDate;
    private int $duration;
    private int $roomId;

    public function __construct(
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

    public function setId(int $id)
    {
        $this->id = $id;
    }

    public function setName(string $name)
    {
        $this->name = $name;
    }

    public function setStartDate(DateTimeImmutable $startDate)
    {
        $this->startDate = $startDate;
    }

    public function setDuration(int $duration)
    {
        $this->duration = $duration;
    }

    public function setRoomId(int $roomId)
    {
        $this->roomId = $roomId;
    }
}

?>
