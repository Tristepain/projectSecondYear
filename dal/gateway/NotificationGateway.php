<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class NotificationGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a notification with its ID.
     * 
     * @param int $id It is the ID of the notification that we are looking for.
     * 
     * @return array|false If the notification is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM notification
            WHERE notification_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Find all notifications.
     * 
     * @return array We return all found notifications.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM notification
            ORDER BY notification_id DESC";

        return $this->db->query($query)->fetchAll();
    }

    /**
     * Delete a notification with its ID.
     * 
     * @param int $id It is the ID of the notification that we want to delete.
     * 
     * @return bool If the notification is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM notification
            WHERE notification_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

?>
