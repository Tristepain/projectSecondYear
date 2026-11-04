<?php

declare(strict_types=1);

namespace dal\gateways;

final class NotificationGateway extends Gateway
{
    /**
     * Find a notification with its ID.
     * 
     * @param int $id It is the ID of the notification that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id): array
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
    public function findAll(): array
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
    public function delete(int $id): bool
    {
        $query = "DELETE FROM notification
                WHERE notification_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    /**
     * Mark a notification as read with its ID.
     * 
     * @param int $id It is the ID of the notification that we want to delete.
     * 
     * @return bool If the notification is read, we return `true`, else we return `false`.
     */
    public function read(int $id): bool
    {
        $query = "UPDATE notification
                SET is_read = TRUE
                WHERE notification_id = :id";
        
        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_BOOL]]);
    }

    /**
     * Insert a new notification.
     *
     * @param string $description The description of the notification.
     * @param DateTimeImmutable $date The date of the notification.
     * @param bool $isRead Indicates whether the notification has been read.
     * @param int $accountId The ID of the associated account.
     *
     * @return int The ID of the inserted notification.
     */
    public function insert(string $description, DateTimeImmutable $date, bool $isRead, int $accountId): int
    {
        $query = "INSERT INTO notification (description, notification_date, is_read, account_id)
                VALUES (:description, :date, :isRead, :accountId)";

        $this->co->executeQuery($query, [
            ':description' => [$description, PDO::PARAM_STR],
            ':date' => [$date->format('Y-m-d H:i:s'), PDO::PARAM_STR],
            ':isRead' => [$isRead, PDO::PARAM_BOOL],
            ':accountId' => [$accountId, PDO::PARAM_INT],
        ]);

        return (int) $this->co->lastInsertId();
    }

    /**
     * Update a notification with its ID.
     * 
     * @param int $id It is the ID of the notification that we want to update.
     * @param string $description The description of the notification.
     * @param DateTimeImmutable $date The date of the notification.
     * @param bool $isRead Indicates whether the notification has been read.
     * @param int $accountId The ID of the associated account.
     * 
     * @return bool If the notification is updated, we return `true`, else we return `false`.
     */
    public function update(int $id, string $description, DateTimeImmutable $date, bool $isRead, int $accountId): bool
    {
        $query = "UPDATE notification
                SET description = :description, notification_date = :date, is_read = :isRead, account_id = :accountId
                WHERE notification_id = :id";

        return $this->co->executeQuery($query, [
            ':id' => [$id, PDO::PARAM_INT],
            ':description' => [$description, PDO::PARAM_STR],
            ':date' => [$date->format('Y-m-d H:i:s'), PDO::PARAM_STR],
            ':isRead' => [$isRead, PDO::PARAM_BOOL],
            ':accountId' => [$accountId, PDO::PARAM_INT],
        ]);
    }
}

?>
