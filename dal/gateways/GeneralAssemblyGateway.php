<?php

declare(strict_types=1);

class GeneralAssemblyGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a general assembly with its ID.
     * 
     * @param int $id It is the ID of the general assembly that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM general_assembly
            WHERE general_assembly_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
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

        $this->co->executeQuery($query);

        return $this->co->getResults();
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

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
