<?php

declare(strict_types=1);

class PoolTableGateway
{
    private Connection $co;

    public function __construct()
    {
        $this->co = new Connection();
    }

    /**
     * Find a pool table with its ID.
     * 
     * @param int $id It is the ID of the pool table that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM pool_table
            WHERE pool_table_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all pool tables.
     * 
     * @return array We return all found pool tables.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM pool_table
            ORDER BY pool_table_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete a pool table with its ID.
     * 
     * @param int $id It is the ID of the pool table that we want to delete.
     * 
     * @return bool If the pool table is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM pool_table
            WHERE pool_table_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
