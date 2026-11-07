<?php

declare(strict_types=1);

namespace models\dal\database\roomElement;

use models\dal\database\roomElement\RoomElement;

class PoolTable extends RoomElement
{
    private int $id;
    private int $number;
    private ?string $style;
    private int $xPosition;
    private int $yPosition;
    private int $roomId;

    /*public function __construct(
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
    }*/

    public function __construct(
        array $params
    ) {
        $this->id           =   $params["id"];
        $this->number       =   $params["number"];
        $this->style        =   $params["style"];
        $this->xPosition    =   $params["xPosition"];
        $this->yPosition    =   $params["yPosition"];
        $this->roomId       =   $params["roomId"];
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
}
