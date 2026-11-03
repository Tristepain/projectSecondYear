<?php

declare(strict_types=1);

namespace dal\gateways;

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
     * Delete a inventory with its ID.
     * 
     * @param int $id It is the ID of the inventory that we want to delete.
     * 
     * @return bool If the inventory is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id): bool
    {
        $query = "DELETE FROM inventory
            WHERE inventory_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    /**
     * Create a new inventory item.
     *
     * @param string $name Name of the item.
     * @param string $category Category of the item.
     * @param int $remainingQuantity Quantity currently remaining.
     * @param int $minimumQuantity Minimum quantity before the item must be restocked.
     *
     * @return bool If the item is created, we return `true`, else we return `false`.
     */
    public function insert(
        string $name,
        string $category,
        int $remainingQuantity,
        int $minimumQuantity
    ): bool {
        $query = "INSERT INTO inventory (
                    name,
                    category,
                    remaining_quantity,
                    minimum_quantity
                )
                VALUES (
                    :name,
                    :category,
                    :remaining_quantity,
                    :minimum_quantity
                )";

        return $this->co->executeQuery($query, [
            ':name'               => [trim($name), PDO::PARAM_STR],
            ':category'           => [trim($category), PDO::PARAM_STR],
            ':remaining_quantity' => [$remainingQuantity, PDO::PARAM_INT],
            ':minimum_quantity'   => [$minimumQuantity, PDO::PARAM_INT],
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
    public function updateById(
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
