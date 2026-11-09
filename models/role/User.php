<?php

declare(strict_types=1);

namespace models\role;


use models\dal\gateways\NotificationGateway;

use DateTimeImmutable;
use Exception;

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

        header('Location: ' . $basePath . '/');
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

        if(!$g->read($id)) {
            throw new Exception("Notification id not found");
        }
    }
}

?>
