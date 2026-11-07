<?php

declare(strict_types=1);

namespace models\dal\database\roomElement;

use models\dal\database\roomElement\RoomElement;

class Point extends RoomElement
{
    private int $id;
    private int $number;
    private int $xPosition;
    private int $yPosition;
    private int $roomId;

    /*public function __construct(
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
    }*/

    public function __construct(
        array $params
    ) {
        $this->id        = $params['id'];
        $this->number    = $params['number'];
        $this->xPosition = $params['xPosition'];
        $this->yPosition = $params['yPosition'];
        $this->roomId    = $params['roomId'];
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
}
