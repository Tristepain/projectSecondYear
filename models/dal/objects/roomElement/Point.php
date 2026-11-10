<?php

declare(strict_types=1);

namespace models\dal\objects\roomElement;

use models\dal\objects\roomElement\RoomElement;

class Point extends RoomElement
{
    private int $number;
    private int $xPosition;
    private int $yPosition;

    public function __construct(array $params)
    {
        $this->id        = $params['id'];
        $this->number    = $params['number'];
        $this->xPosition = $params['xPosition'];
        $this->yPosition = $params['yPosition'];
        $this->roomId    = $params['roomId'];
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
}

?>
