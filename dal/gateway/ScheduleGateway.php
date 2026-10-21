<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class ScheduleGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a schedule with its ID.
     * 
     * @param int $id It is the ID of the schedule that we are looking for.
     * 
     * @return array|false If the schedule is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM schedule
            WHERE schedule_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Find all schedules.
     * 
     * @return array We return all found schedules.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM schedule
            ORDER BY schedule_id DESC";

        return $this->db->query($query)->fetchAll();
    }

    /**
     * Delete a schedule with its ID.
     * 
     * @param int $id It is the ID of the schedule that we want to delete.
     * 
     * @return bool If the schedule is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM schedule
            WHERE schedule_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
