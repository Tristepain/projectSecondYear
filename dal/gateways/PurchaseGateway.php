<?php

declare(strict_types=1);

class PurchaseGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a purchase with its ID.
     * 
     * @param int $id It is the ID of the purchase that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM purchase
            WHERE purchase_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all purchases.
     * 
     * @return array We return all found purchases.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM purchase
            ORDER BY purchase_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete a purchase with its ID.
     * 
     * @param int $id It is the ID of the purchase that we want to delete.
     * 
     * @return bool If the purchase is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM purchase
            WHERE purchase_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
