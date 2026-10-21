<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class PurchaseGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a purchase with its ID.
     * 
     * @param int $id It is the ID of the purchase that we are looking for.
     * 
     * @return array|false If the purchase is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM purchase
            WHERE purchase_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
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

        return $this->db->query($query)->fetchAll();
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

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
