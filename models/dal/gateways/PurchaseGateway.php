<?php

declare(strict_types=1);

namespace models\dal\gateways;

use PDO;

final class PurchaseGateway extends Gateway
{
    public function findById(int $id): array
    {
        $query = "SELECT * FROM purchase
            WHERE purchase_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    public function findAll(): array
    {
        $query = "SELECT * FROM purchase
            ORDER BY purchase_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    public function findLastPrices(): array
    {
        $query = "SELECT DISTINCT ON (inventory_id) inventory_id, price
            FROM purchase
            ORDER BY inventory_id, purchase_date DESC, purchase_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM purchase
            WHERE purchase_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
