<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class StockGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a stock with its ID.
     * 
     * @param int $id It is the ID of the stock that we are looking for.
     * 
     * @return array|false If the stock is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM stock
            WHERE stock_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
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

        return $this->db->query($query)->fetchAll();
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

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
