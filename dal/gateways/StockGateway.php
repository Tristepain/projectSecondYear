<?php

declare(strict_types=1);

class StockGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a stock with its ID.
     * 
     * @param int $id It is the ID of the stock that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM stock
            WHERE stock_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all stocks.
     * 
     * @return array We return all found stocks.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM stock
            ORDER BY stock_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete a stock with its ID.
     * 
     * @param int $id It is the ID of the stock that we want to delete.
     * 
     * @return bool If the stock is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM stock
            WHERE stock_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
