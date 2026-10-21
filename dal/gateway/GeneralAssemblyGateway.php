<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class GeneralAssemblyGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a general assembly with its ID.
     * 
     * @param int $id It is the ID of the general assembly that we are looking for.
     * 
     * @return array|false If the general assembly is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM general_assembly
            WHERE general_assembly_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Find all general assemblies.
     * 
     * @return array We return all found general assemblies.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM general_assembly
            ORDER BY general_assembly_id DESC";

        return $this->db->query($query)->fetchAll();
    }

    /**
     * Delete a general assembly with its ID.
     * 
     * @param int $id It is the ID of the element that we want to delete.
     * 
     * @return bool If the element is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM general_assembly
            WHERE general_assembly_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
