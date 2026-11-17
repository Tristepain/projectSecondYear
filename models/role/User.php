<?php

declare(strict_types=1);

namespace models\role;

use models\dal\gateways\NotificationGateway;
use models\dal\gateways\AccountGateway;
use models\dal\gateways\ReservationGateway;
use models\dal\gateways\PoolTableGateway;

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
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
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

    /**
     * Get the reservations made by a given account.
     *
     * @param int $accountId The account identifier.
     *
     * @return array The reservations of the account.
     */
    public function getReservations(int $accountId): array
    {
        $reservationGateway = new ReservationGateway();

        return $reservationGateway->findByFilters(['user_id' => $accountId]);
    }

    /**
     * Get all reservations to display on the calendar.
     *
     * @return array The reservations, enriched with table and account data.
     */
    public function getCalendarReservations(): array
    {
        $reservationGateway = new ReservationGateway();

        return $reservationGateway->findForCalendar();
    }

    /**
     * Get all the pool tables of the club.
     *
     * @return array The pool tables.
     */
    public function getTables(): array
    {
        $tableGateway = new PoolTableGateway();

        return $tableGateway->findAll();
    }

    /**
     * Make a reservation for the current account.
     *
     * @param \DateTimeImmutable $startDate The start date and time of the reservation.
     * @param int $duration The duration of the reservation, in minutes.
     * @param int $poolTableId The identifier of the pool table.
     * @param int $accountId The identifier of the account.
     *
     * @return int The identifier of the created reservation.
     *
     * @throws \Exception When the reservation overlaps an existing one.
     */
    public function makeReservation(\DateTimeImmutable $startDate, int $duration, int $poolTableId, int $accountId): int
    {
        $reservationGateway = new ReservationGateway();

        // Une table ne peut être réservée que si aucun créneau ne chevauche celui demandé.
        if (count($reservationGateway->findOverlapping($poolTableId, $startDate, $duration)) > 0) {
            throw new \Exception('Ce créneau est déjà réservé sur cette table.');
        }

        return $reservationGateway->insert($startDate, $duration, false, $poolTableId, $accountId);
    }

    /**
     * Cancel a reservation, only if it belongs to the given account.
     *
     * @param int $id The identifier of the reservation to cancel.
     * @param int $accountId The identifier of the account.
     *
     * @return bool Whether the reservation was cancelled.
     */
    public function cancelReservation(int $id, int $accountId): bool
    {
        $reservationGateway = new ReservationGateway();

        $reservation = $reservationGateway->findById($id);

        if (count($reservation) === 0 || (int) $reservation[0]['account_id'] !== $accountId) {
            return false;
        }

        return $reservationGateway->delete($id);
    }

}

?>
