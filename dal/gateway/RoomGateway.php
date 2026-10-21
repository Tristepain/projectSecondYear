<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class RoomGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a room with its ID.
     * 
     * @param int $id It is the ID of the room that we are looking for.
     * 
     * @return array|false If the room is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM room
            WHERE room_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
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

        return $this->db->query($query)->fetchAll();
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

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
