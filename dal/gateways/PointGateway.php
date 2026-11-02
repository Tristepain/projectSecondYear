<?php

declare(strict_types=1);

class PointGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a point with its ID.
     * 
     * @param int $id It is the ID of the point that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM point
            WHERE point_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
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

        $this->co->executeQuery($query);

        return $this->co->getResults();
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

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
