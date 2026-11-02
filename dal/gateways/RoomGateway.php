<?php

declare(strict_types=1);

class RoomGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a room with its ID.
     * 
     * @param int $id It is the ID of the room that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM room
            WHERE room_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all rooms.
     * 
     * @return array We return all found rooms.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM room
            ORDER BY room_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Insert a new room.
     * 
     * @param string $name It is the name of the room.
     * @param string $city It is the city where the room is located.
     * @param string $street It is the street where the room is located.
     * @param int $postalCode It is the postal code of the room.
     * 
     * @return int We return the ID of the inserted room.
     */
    public function insert(string $name, string $city, string $street, int $postalCode) : int
    {
        $query = "INSERT INTO room (name, city, street, postalCode)
            VALUES (:name, :city, :street, :postalCode)";

        $this->co->executeQuery($query, [
            ':name' => [$name, PDO::PARAM_STR],
            ':city' => [$city, PDO::PARAM_STR],
            ':street' => [$street, PDO::PARAM_STR],
            ':postalCode' => [$postalCode, PDO::PARAM_INT]
        ]);

        return (int) $this->co->lastInsertId();
    }

    /**
     * Update a room with its ID.
     * 
     * @param int $id It is the ID of the room that we want to update.
     * @param string $name It is the new name of the room.
     * @param string $city It is the new city of the room.
     * @param string $street It is the new street of the room.
     * @param int $postalCode It is the new postal code of the room.
     * 
     * @return bool If the room is updated, we return `true`, else we return `false`.
     */
    public function updateById(int $id, string $name, string $city, string $street, int $postalCode) : bool
    {
        $query = "UPDATE room
            SET name = :name, city = :city, street = :street, postalCode = :postalCode
            WHERE room_id = :id";

        return $this->co->executeQuery($query, [
            ':id' => [$id, PDO::PARAM_INT],
            ':name' => [$name, PDO::PARAM_STR],
            ':city' => [$city, PDO::PARAM_STR],
            ':street' => [$street, PDO::PARAM_STR],
            ':postalCode' => [$postalCode, PDO::PARAM_INT]
        ]);
    }

    /**
     * Delete a room with its ID.
     * 
     * @param int $id It is the ID of the room that we want to delete.
     * 
     * @return bool If the room is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM room
            WHERE room_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
