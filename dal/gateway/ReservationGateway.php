<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class ReservationGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a reservation with its ID.
     * 
     * @param int $id It is the ID of the reservation that we are looking for.
     * 
     * @return array|false If the reservation is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM reservation
            WHERE reservation_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Find all reservations.
     * 
     * @return array We return all found reservations.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM reservation
            ORDER BY reservation_id DESC";

        return $this->db->query($query)->fetchAll();
    }

    /**
     * Delete a reservation with its ID.
     * 
     * @param int $id It is the ID of the reservation that we want to delete.
     * 
     * @return bool If the reservation is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM reservation
            WHERE reservation_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
