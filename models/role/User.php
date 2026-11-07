<?php

declare(strict_types=1);

namespace models\role;


use models\dal\gateways\AccountGateway;

use models\dal\gateways\NotificationGateway;

final class User
{
    public static function isUser()
    {
        $g = new AccountGateway();

        return isset($_SESSION['accountId']);
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }

        header('Location: index.php');
        exit;

    }

    public function createNotification(string $description, DateTimeImmutable $date, int $accountId): int
    {
        $g = new NotificationGateway();

        return $g->insert($description, $date, FALSE, $accountId);
    }

    public function readNotification(int $id)
    {
        $g = new NotificationGateway();

        if(!g->read($id)) {
            throw new Exception("Notification id not found");
        }
    }
}

?>
