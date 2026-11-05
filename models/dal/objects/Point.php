<?php

declare(strict_types=1);

namespace models\dal\objects;

class Point
{
    private int $id;
    private int $number;
    private int $xPosition;
    private int $yPosition;
    private int $roomId;

    public function __construct(
        int $id,
        int $number,
        int $xPosition,
        int $yPosition,
        int $roomId
    ) {
        $this->id = $id;
        $this->number = $number;
        $this->xPosition = $xPosition;
        $this->yPosition = $yPosition;
        $this->roomId = $roomId;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNumber(): int
    {
        return $this->number;
    }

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

    public function setId(int $id)
    {
        $this->id = $id;
    }

    public function setNumber(int $number)
    {
        $this->number = $number;
    }

    public function setXPosition(int $xPosition)
    {
        $this->xPosition = $xPosition;
    }

    public function setYPosition(int $yPosition)
    {
        $this->yPosition = $yPosition;
    }

    public function setRoomId(int $roomId)
    {
        $this->roomId = $roomId;
    }
}

?>
