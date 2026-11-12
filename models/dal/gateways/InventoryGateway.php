<?php

declare(strict_types=1);

namespace models\dal\gateways;

use PDO;

final class InventoryGateway extends Gateway
{
    /**
     * Find a inventory with its ID.
     *
     * @param int $id It is the ID of the inventory that we are looking for.
     *
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id): array
    {
        $query = "SELECT * FROM inventory
            WHERE inventory_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all inventories.
     *
     * @return array We return all found inventories.
     */
    public function findAll(): array
    {
        $query = "SELECT * FROM inventory
            ORDER BY inventory_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete a inventory with its ID and the purchase associated.
     *
     * @param int $id It is the ID of the inventory that we want to delete.
     *
     * @return bool If the inventory is deleted, we return `true`, else we return `false`.
     */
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

    /**
     * Create a new inventory item.
     *
     * @param string $name Name of the item.
     * @param string $category Category of the item.
     * @param int $remainingQuantity Quantity currently remaining.
     * @param int $minimumQuantity Minimum quantity before the item must be restocked.
     * @param int $clubId The ID of the club the inventory is associated with
     * @param string $price The price of the item
     * @param string $purchasedDate The date Y-m-d the item is bought
     *
     * @return bool If the item is created, we return `true`, else we return `false`.
     */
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

    /**
     * Update a inventory item with its ID.
     *
     * @param int $id It is the ID of the inventory item that we want to update.
     * @param string $name New name of the item.
     * @param string $category New category of the item.
     * @param int $remainingQuantity New remaining quantity.
     * @param int $minimumQuantity New minimum quantity.
     *
     * @return bool If the item is updated, we return `true`, else we return `false`.
     */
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
