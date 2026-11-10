<?php

declare(strict_types=1);

namespace models\dal\objects;

use models\dal\objects\Data;

use DateTimeImmutable;

class Purchase extends Data
{
    private DateTimeImmutable $purchaseDate;
    private int $quantity;
    private string $price; // !!! It's a NUMERIC(10,2), so it is better to kept it as a string to avoid float rounding
    private int $inventoryId;

    public function __construct(array $params)
    {
        $this->id           = $params["id"];
        $this->purchaseDate = $params["purchaseDate"];
        $this->quantity     = $params["quantity"];
        $this->price        = $params["price"];
        $this->inventoryId  = $params["inventoryId"];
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
