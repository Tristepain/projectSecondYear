<?php

declare(strict_types=1);

namespace models\dal\objects;

class PoolTable
{
    private int $id;
    private int $number;
    private ?string $style;
    private int $xPosition;
    private int $yPosition;
    private int $roomId;

    public function __construct(
        int $id,
        int $number,
        ?string $style,
        int $xPosition,
        int $yPosition,
        int $roomId
    ) {
        $this->id = $id;
        $this->number = $number;
        $this->style = $style;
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

    public function getStyle(): ?string
    {
        return $this->style;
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

    public function setStyle(?string $style)
    {
        $this->style = $style;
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
