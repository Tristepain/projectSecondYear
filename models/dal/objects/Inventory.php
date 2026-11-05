<?php

declare(strict_types=1);

namespace models\dal\objects;

class Inventory
{
    private int $id;
    private string $name;
    private ?string $category;
    private int $remainingQuantity;
    private int $minimumQuantity;
    private int $clubId;

    public function __construct(
        int $id,
        string $name,
        ?string $category,
        int $remainingQuantity,
        int $minimumQuantity,
        int $clubId
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->category = $category;
        $this->remainingQuantity = $remainingQuantity;
        $this->minimumQuantity = $minimumQuantity;
        $this->clubId = $clubId;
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

    public function setId(int $id)
    {
        $this->id = $id;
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
