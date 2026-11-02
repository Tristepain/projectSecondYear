<?php

declare(strict_types=1);

class NotificationGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a notification with its ID.
     * 
     * @param int $id It is the ID of the notification that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM notification
            WHERE notification_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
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

        $this->co->executeQuery($query);

        return $this->co->getResults();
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

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
