<?php

declare(strict_types=1);

namespace models;

class Purchase
{
    private int $id;
    private DateTimeImmutable $purchaseDate;
    private int $quantity;
    private string $price; // !!! It's a NUMERIC(10,2), so it is better to kept it as a string to avoid float rounding
    private int $stockId;

    public function __construct(
        int $id,
        DateTimeImmutable $purchaseDate,
        int $quantity,
        string $price,
        int $stockId
    ) {
        $this->id = $id;
        $this->purchaseDate = $purchaseDate;
        $this->quantity = $quantity;
        $this->price = $price;
        $this->stockId = $stockId;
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

    public function getStockId(): int
    {
        return $this->stockId;
    }
}
