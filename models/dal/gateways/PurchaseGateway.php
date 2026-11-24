<?php

declare(strict_types=1);

namespace models\dal\gateways;

final class PurchaseGateway extends Gateway
{
    public function findLastPrices(): array
    {
        $query = "SELECT DISTINCT ON (inventory_id) inventory_id, price
            FROM purchase
            ORDER BY inventory_id, purchase_date DESC, purchase_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }
}
