<?php

declare(strict_types=1);

namespace models\dal\gateways;

use PDO;

final class InventoryGateway extends Gateway
{
    public function findById(int $id): array
    {
        $query = "SELECT * FROM inventory
            WHERE inventory_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    public function findAll(): array
    {
        $query = "SELECT * FROM inventory
            ORDER BY inventory_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    public function delete(int $id): bool
    {
        $query = "WITH deleted_purchases AS (
                    DELETE FROM purchase
                    WHERE inventory_id = :purchase_id
                )
                DELETE FROM inventory
                WHERE inventory_id = :id";

        return $this->co->executeQuery($query, [
            ':purchase_id' => [$id, PDO::PARAM_INT],
            ':id'          => [$id, PDO::PARAM_INT],
        ]);
    }

    public function insert(
        string $name,
        string $category,
        int $remainingQuantity,
        int $minimumQuantity,
        int $clubId,
        string $price,
        string $purchaseDate
    ): bool {
        $query = "WITH new_item AS (
                    INSERT INTO inventory (name, category, remaining_quantity, minimum_quantity, club_id)
                    VALUES (:name, :category, :remaining_quantity, :minimum_quantity, :club_id)
                    RETURNING inventory_id, remaining_quantity
                )
                INSERT INTO purchase (purchase_date, quantity, price, inventory_id)
                SELECT :purchase_date, remaining_quantity, :price, inventory_id
                FROM new_item";

        return $this->co->executeQuery($query, [
            ':name'               => [trim($name), PDO::PARAM_STR],
            ':category'           => [trim($category), PDO::PARAM_STR],
            ':remaining_quantity' => [$remainingQuantity, PDO::PARAM_INT],
            ':minimum_quantity'   => [$minimumQuantity, PDO::PARAM_INT],
            ':club_id'            => [$clubId, PDO::PARAM_INT],
            ':purchase_date'      => [$purchaseDate, PDO::PARAM_STR],
            ':price'              => [$price, PDO::PARAM_STR],
        ]);
    }

    public function update(
        int $id,
        string $name,
        string $category,
        int $remainingQuantity,
        int $minimumQuantity
    ): bool {
        $query = "UPDATE inventory
                SET name = :name,
                    category = :category,
                    remaining_quantity = :remaining_quantity,
                    minimum_quantity = :minimum_quantity
                WHERE inventory_id = :id";

        return $this->co->executeQuery($query, [
            ':id'                 => [$id, PDO::PARAM_INT],
            ':name'               => [trim($name), PDO::PARAM_STR],
            ':category'           => [trim($category), PDO::PARAM_STR],
            ':remaining_quantity' => [$remainingQuantity, PDO::PARAM_INT],
            ':minimum_quantity'   => [$minimumQuantity, PDO::PARAM_INT],
        ]);
    }
}

?>
