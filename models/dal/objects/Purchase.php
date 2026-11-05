<?php

declare(strict_types=1);

namespace models\dal\objects;

class Purchase
{
    private int $id;
    private DateTimeImmutable $purchaseDate;
    private int $quantity;
    private string $price; // !!! It's a NUMERIC(10,2), so it is better to kept it as a string to avoid float rounding
    private int $inventoryId;

    public function __construct(
        int $id,
        DateTimeImmutable $purchaseDate,
        int $quantity,
        string $price,
        int $inventoryId
    ) {
        $this->id = $id;
        $this->purchaseDate = $purchaseDate;
        $this->quantity = $quantity;
        $this->price = $price;
        $this->inventoryId = $inventoryId;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getPurchaseDate(): DateTimeImmutable
    {
        return $this->purchaseDate;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getPrice(): string
    {
        return $this->price;
    }

    public function getinventoryId(): int
    {
        return $this->inventoryId;
    }

    public function setId(int $id)
    {
        $this->id = $id;
    }

    public function setPurchaseDate(DateTimeImmutable $purchaseDate)
    {
        $this->purchaseDate = $purchaseDate;
    }

    public function setQuantity(int $quantity)
    {
        $this->quantity = $quantity;
    }

    public function setPrice(string $price)
    {
        $this->price = $price;
    }

    public function setInventoryId(int $inventoryId)
    {
        $this->inventoryId = $inventoryId;
    }
}

?>
