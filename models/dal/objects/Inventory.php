<?php

declare(strict_types=1);

namespace models\dal\objects;

use models\dal\objects\Data;

class Inventory extends Data
{
    private string $name;
    private ?string $category;
    private int $remainingQuantity;
    private int $minimumQuantity;
    private int $clubId;

    public function __construct(array $params)
    {
        $this->id                   = $params["id"];
        $this->name                 = $params["name"];
        $this->category             = $params["category"];
        $this->remainingQuantity    = $params["remainingQuantity"];
        $this->minimumQuantity      = $params["minimumQuantity"];
        $this->clubId               = $params["clubId"];
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function getRemainingQuantity(): int
    {
        return $this->remainingQuantity;
    }

    public function getMinimumQuantity(): int
    {
        return $this->minimumQuantity;
    }

    public function getClubId(): int
    {
        return $this->clubId;
    }

    public function isLow(): bool
    {
        return $this->remainingQuantity <= $this->minimumQuantity;
    }

    public function setName(string $name)
    {
        $this->name = $name;
    }

    public function setCategory(?string $category)
    {
        $this->category = $category;
    }

    public function setRemainingQuantity(int $remainingQuantity)
    {
        $this->remainingQuantity = $remainingQuantity;
    }

    public function setMinimumQuantity(int $minimumQuantity)
    {
        $this->minimumQuantity = $minimumQuantity;
    }

    public function setClubId(int $clubId)
    {
        $this->clubId = $clubId;
    }
}

?>
