<?php

declare(strict_types=1);

namespace models\role;

use models\dal\gateways\NotificationGateway;

final class User
{
    public static function isUser()
    {
        return true;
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
