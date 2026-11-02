<?php

declare(strict_types=1);

class AdhesionGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find an adhesion with its ID.
     * 
     * @param int $id It is the ID of the adhesion that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM adhesion
            WHERE adhesion_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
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

        $this->co->executeQuery($query);

        return $this->co->getResults();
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

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
