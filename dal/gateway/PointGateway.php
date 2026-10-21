<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class PointGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a point with its ID.
     * 
     * @param int $id It is the ID of the point that we are looking for.
     * 
     * @return array|false If the point is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM point
            WHERE point_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Find all points.
     * 
     * @return array We return all found points.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM point
            ORDER BY point_id DESC";

        return $this->db->query($query)->fetchAll();
    }

    /**
     * Delete a point with its ID.
     * 
     * @param int $id It is the ID of the point that we want to delete.
     * 
     * @return bool If the point is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM point
            WHERE point_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
