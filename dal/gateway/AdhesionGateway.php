<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class AdhesionGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find an adhesion with its ID.
     * 
     * @param int $id It is the ID of the adhesion that we are looking for.
     * 
     * @return array|false If the adhesion is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM adhesion
            WHERE adhesion_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Find all adhesions.
     * 
     * @return array We return all found adhesions.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM adhesion
            ORDER BY adhesion_id DESC";

        return $this->db->query($query)->fetchAll();
    }

    /**
     * Delete an adhesion with its ID.
     * 
     * @param int $id It is the ID of the adhesion that we want to delete.
     * 
     * @return bool If the adhesion is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM adhesion
            WHERE adhesion_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
