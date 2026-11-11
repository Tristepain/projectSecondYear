<?php

declare(strict_types=1);

namespace models\dal\objects\clubElement;

use models\dal\objects\clubElement\ClubElement;

class Inventory extends ClubElement
{
    private int $id;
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

    public function getId(): int
    {
        return $this->id;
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
}

?>
