<?php

declare(strict_types=1);

class PoolTableGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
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
     * Insert a new pool table.
     * 
     * @param int $number It is the number of the pool table.
     * @param string $type It is the type of the pool table.
     * @param int $coX It is the X coordinate of the pool table.
     * @param int $coY It is the Y coordinate of the pool table.
     * @param int $rotation It is the rotation of the pool table.
     * 
     * @return int We return the ID of the inserted pool table.
     */
    public function insert(int $number, string $type, int $coX, int $coY, int $rotation) : int
    {
        $query = "INSERT INTO pool_table (number, type, coX, coY, rotation)
            VALUES (:number, :type, :coX, :coY, :rotation)";

        $this->co->executeQuery($query, [
            ':number' => [$number, PDO::PARAM_INT],
            ':type' => [$type, PDO::PARAM_STR],
            ':coX' => [$coX, PDO::PARAM_INT],
            ':coY' => [$coY, PDO::PARAM_INT],
            ':rotation' => [$rotation, PDO::PARAM_INT]
        ]);

        return (int) $this->co->lastInsertId();
    }

    /**
     * Update a pool table with its ID.
     * 
     * @param int $id It is the ID of the pool table that we want to update.
     * @param int $number It is the new number of the pool table.
     * @param string $type It is the new type of the pool table.
     * @param int $coX It is the new X coordinate of the pool table.
     * @param int $coY It is the new Y coordinate of the pool table.
     * @param int $rotation It is the new rotation of the pool table.
     * 
     * @return bool If the pool table is updated, we return `true`, else we return `false`.
     */
    public function updateById(int $id, int $number, string $type, int $coX, int $coY, int $rotation) : bool
    {
        $query = "UPDATE pool_table
            SET number = :number, type = :type, coX = :coX, coY = :coY, rotation = :rotation
            WHERE pool_table_id = :id";

        return $this->co->executeQuery($query, [
            ':id' => [$id, PDO::PARAM_INT],
            ':number' => [$number, PDO::PARAM_INT],
            ':type' => [$type, PDO::PARAM_STR],
            ':coX' => [$coX, PDO::PARAM_INT],
            ':coY' => [$coY, PDO::PARAM_INT],
            ':rotation' => [$rotation, PDO::PARAM_INT]
        ]);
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
