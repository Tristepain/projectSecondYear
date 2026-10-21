<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class PoolTableGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a pool table with its ID.
     * 
     * @param int $id It is the ID of the pool table that we are looking for.
     * 
     * @return array|false If the pool table is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM pool_table
            WHERE pool_table_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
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

        return $this->db->query($query)->fetchAll();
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

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
