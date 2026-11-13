<?php

declare(strict_types=1);

namespace models\role;

use models\dal\gateways\NotificationGateway;
use models\dal\gateways\AccountGateway;

use DateTimeImmutable;
use Exception;
use PDOException;

final class User
{
    public static function isUser(): bool
    {
        return isset($_SESSION['accountId']);
    }

    public function logout()
    {
        global $basePath;

        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }
    }

    /**
     * Create a notification for a specified account.
     * 
     * @param string $description The description of the notification.
     * @param DateTimeImmutable $date The creation date of the notification.
     * @param int $accountId The account associated to the notification.
     */
    public function createNotification(string $description, DateTimeImmutable $date, int $accountId)
    {
        $notificationGateway = new NotificationGateway();

        $notificationGateway->insert($description, $date, false, $accountId);
    }

    /**
     * Read all notifications for a specified account.
     * 
     * @param int $accountId The account associated to the notification.
     */
    public function readNotification(int $accountId)
    {
        global $errors;

        $notificationGateway = new NotificationGateway();

        if(!$notificationGateway->readByAccount($accountId)) {
            $errors[] = "Account Id not found";
        }
    }

    /**
     * Get all unread notifications for a specified account.
     * 
     * @param int $accountId The account associated to the notification.
     * 
     * @return array The notifications of the account.
     */
    public function getNotifications(int $accountId): array
    {
        $notificationGateway = new NotificationGateway();

        return $notificationGateway->findUnreadByAccount($accountId);
    }

    /**
     * Delete a specified account.
     * 
     * @param int $id The account that will be deleted.
     * 
     * @return bool If the account is deleted or not.
     */
    public function deleteAccount(int $id): bool
    {
        $g = new AccountGateway();

        return($g->delete($id));
    }

    /**
     * Update a specified account.
     * 
     * @param array $params The differents parameters to modify an account.
     * 
     * @return bool If the account is updated or not.
     */
    public function updateAccount(array $params): bool
    {
        $g = new AccountGateway();

        $paramsUser = $_SESSION['user']->toArray();

        foreach($paramsUser as $key => $value)
        {
            if($value != $params[$key] && $params[$key] != "")
            {
                $paramsUser[$key] = $params[$key];
            }
        }
        return($g->update($paramsUser));
    }
    public function getTournaments(): array
    {
        $g = new TournamentGateway();
 
        return $g->findAll();
    }

        public function createTournament(string $name, string $format, DateTimeImmutable $startDate, int $duration): int
    {
        $g = new TournamentGateway();
 
        return $g->insert($name, $format, $startDate->format('Y-m-d H:i:s'), $duration);
    }

}

?>
