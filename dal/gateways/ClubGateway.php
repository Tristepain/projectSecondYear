<?php

declare(strict_types=1);

class ClubGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a club with its ID.
     * 
     * @param int $id It is the ID of the club that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM club
            WHERE club_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find a club with its name.
     * 
     * @param string $name It is the name of the club that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findByName(string $name) : array
    {
        $query = "SELECT * FROM club
            WHERE name LIKE :name
            ORDER BY name";

        $this->co->executeQuery($query, [':name' => [$name, PDO::PARAM_STR]]);

        return $this->co->getResults();
    }

    /**
     * Find all clubs.
     * 
     * @return array We return all found clubs.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM club
            ORDER BY club_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete an element with its ID.
     * 
     * @param int $id It is the ID of the element that we want to delete.
     * 
     * @return bool If the element is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM club
            WHERE club_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    /**
     * Create a new club.
     * 
     * @param string $name It is the name of the created row.
     * 
     * @return bool It is the ID of the created row.
     */
    public function create(string $name) : bool
    {
        $query = "INSERT INTO club (name)
            VALUES (:name)";

        return $this->co->executeQuery($query, [':name' => [$name, PDO::PARAM_STR]]);
    }

    /**
     * Change the name of a existing club.
     * 
     * @param int $id It is the ID of the club that we want to change the name.
     * @param string $name It is the new name of the club.
     * 
     * @return bool If the name has been updated we return `true`, else we return `false`.
     */
    public function updateName(int $id, string $name) : bool
    {
        $query = "UPDATE club
            SET name = :name
            WHERE club_id = :id";

        return $this->co->executeQuery($query, [
            ':id'   => [$id, PDO::PARAM_INT],
            ':name' => [$name, PDO::PARAM_STR],
        ]);
    }
}

?>
