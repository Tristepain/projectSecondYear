<?php

declare(strict_types=1);

namespace models\dal\objects\roomElement;

use models\dal\objects\roomElement\RoomElement;

class PoolTable extends RoomElement
{
    private int $number;
    private ?string $style;
    private int $xPosition;
    private int $yPosition;

    public function __construct(array $params)
    {
        $this->id           =   $params["id"];
        $this->number       =   $params["number"];
        $this->style        =   $params["style"];
        $this->xPosition    =   $params["xPosition"];
        $this->yPosition    =   $params["yPosition"];
        $this->roomId       =   $params["roomId"];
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
}

?>
