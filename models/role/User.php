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

        header('Location: ' . $basePath . '/');
        exit;
    }

    public function createNotification(string $description, DateTimeImmutable $date, int $accountId): int
    {
        $g = new NotificationGateway();

        return $g->insert($description, $date, false, $accountId);
    }

    public function readNotification(int $id)
    {
        global $errors;

        $g = new NotificationGateway();

        if(!$g->read($id)) {
            $errors[] = "Notification Id not found";
        }
    }

    public function delete(int $id): bool
    {
        $g = new AccountGateway();

        return($g->delete($id));
    }

    public function update(array $params): bool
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
