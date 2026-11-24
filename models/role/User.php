<?php

declare(strict_types=1);

namespace models\role;

use models\gateways\NotificationGateway;
use models\gateways\AccountGateway;
use models\gateways\AdhesionGateway;
use models\gateways\ReservationGateway;
use models\gateways\PoolTableGateway;
use models\gateways\PointGateway;
use models\gateways\ScheduleGateway;
use models\gateways\GeneralAssemblyGateway;
use models\gateways\RoomGateway;
use models\objects\Room;
use DateTimeImmutable;

final class User
{
    private const CLUB_ID = 1;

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

                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }

            session_destroy();
        }
    }

    /**
     * Create a notification for a specified account and optionally email it.
     *
     * @param string $description The description of the notification.
     * @param DateTimeImmutable $date The creation date of the notification.
     * @param int $accountId The account associated to the notification.
     * @param bool $isEmail Whether the notification is also sent by email.
     */
    public function createNotification(string $description, DateTimeImmutable $date, int $accountId, bool $isEmail): void
    {
        $notificationGateway = new NotificationGateway();
        $notificationGateway->insert($description, $date, false, $accountId);

        if ($isEmail) {
            $accountGateway = new AccountGateway();
            $account = $accountGateway->findById($accountId)[0] ?? null;

            if ($account !== null && $account['is_email']) {
                sendEmail($account['email'], 'Nouvelle notification', $description, $date);
            }
        }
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
     * Get the name of an account, to display it in the pages.
     *
     * @param int $accountId The ID of the account.
     *
     * @return ?array The `first_name` and `last_name` of the account, or `null` if it doesn't exist.
     */
    public function getAccountName(int $accountId): ?array
    {
        $g = new AccountGateway();

        $account = $g->findById($accountId)[0] ?? null;

        if ($account === null) {
            return null;
        }

        return [
            'first_name' => $account['first_name'],
            'last_name' => $account['last_name'],
        ];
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

        return $g->delete($id);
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
        return $g->update($paramsUser);
    }

    /**
     * Get the general assemblies that have not started yet.
     *
     * @return array The upcoming general assemblies with their `room_id`, the soonest first.
     */
    public function getUpcomingGeneralAssemblies(): array
    {
        $g = new GeneralAssemblyGateway();

        return $g->findUpcoming();
    }

    // Rooms

    /**
     * Get the rooms of the club.
     *
     * @return Room[] The rooms of the club, sorted by name.
     */
    public function getRooms(): array
    {
        $gateway = new RoomGateway();

        return array_map(
            fn(array $row): Room => new Room([
                'id'         => (int) $row['room_id'],
                'name'       => (string) $row['name'],
                'street'     => (string) ($row['street'] ?? ''),
                'city'       => (string) ($row['city'] ?? ''),
                'postalCode' => (string) ($row['postal_code'] ?? ''),
                'clubId'     => (int) $row['club_id'],
            ]),
            $gateway->findByClub(self::CLUB_ID)
        );
    }

    // Tournament

    /**
     * Get the tournaments that have not started yet.
     *
     * @return array The upcoming tournaments, one row per room they use (`room_id`), the soonest first.
     */
    public function getTournaments(): array
    {
        $g = new ReservationGateway();

        return $g->findUpcomingTournaments();
    }

    /**
     * Tell whether an account has the right to organize tournaments.
     *
     * @param int $accountId The ID of the account.
     *
     * @return bool `true` if the account exists and its "tournament organization" right is granted.
     */
    public function canOrganizeTournaments(int $accountId): bool
    {
        $g = new AdhesionGateway();

        return $g->isTournament($accountId, self::CLUB_ID);
    }

    /**
     * Organize a tournament as a member: the account must have the tournament organization right.
     *
     * @param int $accountId The ID of the organizer account.
     * @param DateTimeImmutable $startDate The start date of the tournament.
     * @param int $duration The duration of the tournament, in minutes.
     * @param array $poolTableIds The IDs of the pool tables reserved for the tournament.
     *
     * @return int The ID of the new tournament.
     *
     * @throws \DomainException 403 without the right, or any error of `checkTournamentSlot`.
     */
    public function createMyTournament(int $accountId, DateTimeImmutable $startDate, int $duration, array $poolTableIds): int
    {
        if (!$this->canOrganizeTournaments($accountId)) {
            throw new \DomainException("You don't have the right to organize tournaments", 403);
        }

        self::checkTournamentSlot($startDate, $duration, $poolTableIds);

        $g = new ReservationGateway();

        return $g->insertTournament($accountId, $startDate, $duration, $poolTableIds);
    }

    /**
     * Cancel a tournament organized by the account, before it starts.
     *
     * @param int $accountId The ID of the account asking for the cancellation.
     * @param int $tournamentId The ID of the tournament.
     *
     * @throws \DomainException 404 if the tournament doesn't exist, 403 if the account isn't its organizer,
     *                          409 if it has already started.
     */
    public function cancelMyTournament(int $accountId, int $tournamentId): void
    {
        $g = new ReservationGateway();

        $tournament = $g->findTournamentById($tournamentId);

        if ($tournament === null) {
            throw new \DomainException("This tournament doesn't exist", 404);
        }

        if ((int) $tournament['account_id'] !== $accountId) {
            throw new \DomainException("Only the organizer can cancel this tournament", 403);
        }

        if (new DateTimeImmutable($tournament['start_date']) <= new DateTimeImmutable()) {
            throw new \DomainException("A tournament that has started can't be cancelled", 409);
        }

        $g->deleteTournament($tournamentId);
    }

    /**
     * Check that a tournament can take place: it starts in the future, on existing pool tables
     * that have no reservation during its time slot.
     *
     * @param DateTimeImmutable $startDate The start date of the tournament.
     * @param int $duration The duration of the tournament, in minutes.
     * @param array $poolTableIds The IDs of the pool tables reserved for the tournament.
     *
     * @throws \DomainException 400 if the date is past, the duration isn't positive, no table is given
     *                          or a table doesn't exist; 409 if a table is already reserved.
     */
    public static function checkTournamentSlot(DateTimeImmutable $startDate, int $duration, array $poolTableIds): void
    {
        if ($startDate <= new DateTimeImmutable()) {
            throw new \DomainException("A tournament must start in the future", 400);
        }

        if ($duration <= 0) {
            throw new \DomainException("A tournament must last at least one minute", 400);
        }

        if ($poolTableIds === []) {
            throw new \DomainException("A tournament needs at least one table", 400);
        }

        $tableGateway = new PoolTableGateway();

        $existingIds = array_map('intval', array_column($tableGateway->findAll(), 'pool_table_id'));

        if (array_diff($poolTableIds, $existingIds) !== []) {
            throw new \DomainException("A selected table doesn't exist", 400);
        }

        $reservationGateway = new ReservationGateway();

        $busyTableNumbers = $reservationGateway->findBusyTableNumbers($poolTableIds, $startDate, $duration);

        if ($busyTableNumbers !== []) {
            throw new \DomainException(
                "These tables are already reserved during this time slot: " . implode(', ', $busyTableNumbers),
                409
            );
        }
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
     * @return array The reservations, enriched with room, table and account data.
     */
    public function getCalendarReservations(): array
    {
        $reservationGateway = new ReservationGateway();

        return $reservationGateway->findForCalendar();
    }

    /**
     * Get the pool tables of every room.
     *
     * @return array The pool tables with their `room_id`, sorted by room then by number.
     */
    public function getTables(): array
    {
        $tableGateway = new PoolTableGateway();

        return $tableGateway->findAllByRoom();
    }

    /**
     * Get the outline points of every room.
     *
     * @return array The points with their `room_id`, sorted by room then by number.
     */
    public function getPoints(): array
    {
        $pointGateway = new PointGateway();

        return $pointGateway->findAllByRoom();
    }

    /**
     * Get the weekly opening hours of every room.
     *
     * @return array The schedules with their `room_id`, sorted by room, day then opening time.
     */
    public function getSchedules(): array
    {
        $scheduleGateway = new ScheduleGateway();

        return $scheduleGateway->findAllByRoom();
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
     * @throws \DomainException 409 when the reservation overlaps an existing one.
     */
    public function makeReservation(\DateTimeImmutable $startDate, int $duration, int $poolTableId, int $accountId): int
    {
        $reservationGateway = new ReservationGateway();

        // Une table ne peut être réservée que si aucun créneau ne chevauche celui demandé.
        if (count($reservationGateway->findOverlapping($poolTableId, $startDate, $duration)) > 0) {
            throw new \DomainException('Ce créneau est déjà réservé sur cette table.', 409);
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
