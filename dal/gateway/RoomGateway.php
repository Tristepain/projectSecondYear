<?php

declare(strict_types=1);

class RoomGateway
{
    private Connection $co;

    public function __construct()
    {
        $this->co = new Connection();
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
