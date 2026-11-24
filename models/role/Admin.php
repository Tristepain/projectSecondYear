<?php

declare(strict_types=1);

namespace models\role;

use models\gateways\AccountGateway;
use models\gateways\AdhesionGateway;
use models\gateways\GeneralAssemblyGateway;
use models\gateways\InventoryGateway;
use models\gateways\PurchaseGateway;
use models\gateways\ReportGateway;
use models\gateways\ReservationGateway;
use models\gateways\RoomGateway;
use models\objects\Room;

final class Admin
{
    private const CLUB_ID = 1;

    public static function isAdmin(): bool
    {
        if (!isset($_SESSION['accountId'])) {
            return false;
        }

        $g = new AdhesionGateway();

        return $g->isAdmin((int) $_SESSION['accountId'], self::CLUB_ID);
    }

    // Members

    /**
     * List the club's accounts, split between membership requests and validated members.
     *
     * @return array The `newAdherents` and `adherents` account rows and their counts, ready for the members view.
     */
    public function getMembers(): array
    {
        $accountGateway = new AccountGateway();
        $adhesionGateway = new AdhesionGateway();

        $adhesions = array_column($adhesionGateway->findAllByClub(self::CLUB_ID), null, 'account_id');

        $accounts = array_map(
            fn(array $account): array => self::withMembership($account, $adhesions[$account['account_id']] ?? null),
            $accountGateway->findAll()
        );

        $newAdherents = self::filterByMembershipState($accounts, 'pending');
        $adherents = self::filterByMembershipState($accounts, 'validated');

        return [
            "newAdherents" => $newAdherents,
            "adherents"    => $adherents,
            "nbNew"        => count($newAdherents),
            "nbMember"     => count($adherents),
            "nbAdherents"  => count($newAdherents) + count($adherents)
        ];
    }

    /**
     * Get an account with its ID, to display it in the account page.
     *
     * @param int $id The ID of the account.
     *
     * @return ?array The account row with its club `membership_state`, `is_admin` and `is_tournament`,
     *                or `null` if no account has this ID.
     */
    public function getMemberById(int $id): ?array
    {
        $accountGateway = new AccountGateway();

        $account = $accountGateway->findById($id)[0] ?? null;

        if ($account === null) {
            return null;
        }

        $adhesionGateway = new AdhesionGateway();

        return self::withMembership($account, $adhesionGateway->findByAccount($id, self::CLUB_ID));
    }

    /**
     * Add to an account row the membership data of the club, read from its adhesion row.
     *
     * @param array $account The account row.
     * @param ?array $adhesion The adhesion row of the account in the club, or `null` if it has none.
     *
     * @return array The account row with `membership_state` (`null` without adhesion), `is_admin` and `is_tournament`.
     */
    private static function withMembership(array $account, ?array $adhesion): array
    {
        return [
            ...$account,
            'membership_state' => $adhesion['state'] ?? null,
            'is_admin' => (bool) ($adhesion['is_admin'] ?? false),
            'is_tournament' => (bool) ($adhesion['is_tournament'] ?? false),
        ];
    }

    /**
     * Validate the membership of an account in the club.
     *
     * @param int $accountId The ID of the account to validate.
     *
     * @return bool `true` if the membership is now validated, otherwise `false`.
     */
    public function validateMembership(int $accountId): bool
    {
        $gateway = new AdhesionGateway();

        return $gateway->validate($accountId, self::CLUB_ID);
    }

    /**
     * Keep the account rows whose membership is in the given state.
     *
     * @param array $accounts Account rows holding a `membership_state` column.
     * @param string $state The `ADHESION.state` value to keep: `pending`, `validated` or `rejected`.
     *
     * @return array The matching rows, re-indexed from 0.
     */
    private static function filterByMembershipState(array $accounts, string $state): array
    {
        return array_values(array_filter(
            $accounts,
            fn(array $account): bool => ($account['membership_state'] ?? 'pending') === $state
        ));
    }

    public function deleteUserAccount(int $id): bool
    {
        $adhesionGateway = new AdhesionGateway();

        if ($adhesionGateway->isAdmin($id, self::CLUB_ID)) {
            return false;
        }

        $accountGateway = new AccountGateway();

        return $accountGateway->deleteAccount($id);
    }

    // Rooms

    public function findAllRooms(): array
    {
        $gateway = new RoomGateway();

        return array_map(
            fn(array $row) => new Room([
                'id'         => (int) $row['room_id'],
                'name'       => $row['name'],
                'street'     => $row['street'],
                'city'       => $row['city'],
                'postalCode' => $row['postal_code'],
                'clubId'     => (int) $row['club_id'],
            ]),
            $gateway->findAll()
        );
    }

    public function deleteRoom(int $id): bool
    {
        $gateway = new RoomGateway();

        try {
            return $gateway->delete($id);
        } catch (\PDOException $e) {
            return false;
        }
    }

    // Reports

    public const RESOLVED_PERIODS = [
        '1m' => '1 month',
        '3m' => '3 months',
        '6m' => '6 months',
        'all' => null,
    ];

    public const DEFAULT_RESOLVED_PERIOD = '3m';

    public function findAllReports(string $period = self::DEFAULT_RESOLVED_PERIOD): array
    {
        $gateway = new ReportGateway();
        $reports = $gateway->findAll();

        $interval = array_key_exists($period, self::RESOLVED_PERIODS)
            ? self::RESOLVED_PERIODS[$period]
            : self::RESOLVED_PERIODS[self::DEFAULT_RESOLVED_PERIOD];

        if ($interval === null) {
            return $reports;
        }

        $limit = new \DateTimeImmutable('-' . $interval);

        return array_values(array_filter(
            $reports,

            function (array $report) use ($limit): bool {
                if ($report['state'] !== 'resolved') {
                    return true; // signalement ouvert et en cours ne sont pas filtrés
                }

                $resolvedDate = new \DateTimeImmutable($report['update_date'] ?? $report['report_date']);
                return $resolvedDate >= $limit;
            }
        ));
    }

    public function updateReportStatus(int $id, string $status): void
    {
        $gateway = new ReportGateway();

        $gateway->updateStatus($id, $status);
    }

    // Inventory

    public function findAllInventory(): array
    {
        $inventoryGateway = new InventoryGateway();
        $purchaseGateway = new PurchaseGateway();

        $prices = array_column($purchaseGateway->findLastPrices(), 'price', 'inventory_id');

        return array_map(
            fn(array $item) => $item + ['price' => $prices[$item['inventory_id']] ?? null],
            $inventoryGateway->findAll()
        );
    }

    public function createInventoryItem(
        string $name,
        string $category,
        int $remainingQuantity,
        int $minimumQuantity,
        string $price,
        string $purchaseDate
    ): bool {
        $gateway = new InventoryGateway();

        return $gateway->insert(
            $name,
            $category,
            $remainingQuantity,
            $minimumQuantity,
            self::CLUB_ID,
            $price,
            $purchaseDate
        );
    }

    public function updateInventoryItem(
        int $id,
        string $name,
        string $category,
        int $remainingQuantity,
        int $minimumQuantity
    ): bool {
        $gateway = new InventoryGateway();

        return $gateway->update($id, $name, $category, $remainingQuantity, $minimumQuantity);
    }

    public function deleteInventoryItem(int $id): bool
    {
        $gateway = new InventoryGateway();

        return $gateway->delete($id);
    }

    // Events

    public function getEvents(): array
    {
        $reservationGateway = new ReservationGateway();
        $assemblyGateway = new GeneralAssemblyGateway();

        return [
            "tournaments" => $reservationGateway->findUpcomingTournaments(),
            "assemblies"  => $assemblyGateway->findAll()
        ];
    }

    /**
     * Organize a tournament as an administrator. Unlike members, administrators don't need
     * the tournament organization right.
     *
     * @param int $accountId The ID of the administrator account recorded as the organizer.
     * @param \DateTimeImmutable $startDate The start date of the tournament.
     * @param int $duration The duration of the tournament, in minutes.
     * @param array $poolTableIds The IDs of the pool tables reserved for the tournament.
     *
     * @return int The ID of the new tournament.
     *
     * @throws \DomainException Any error of `User::checkTournamentSlot`.
     */
    public function createTournament(int $accountId, \DateTimeImmutable $startDate, int $duration, array $poolTableIds): int
    {
        User::checkTournamentSlot($startDate, $duration, $poolTableIds);

        $gateway = new ReservationGateway();

        return $gateway->insertTournament($accountId, $startDate, $duration, $poolTableIds);
    }

    /**
     * Delete any tournament, whoever organized it and even if it has started.
     *
     * @param int $tournamentId The ID of the tournament.
     *
     * @throws \DomainException 404 if the tournament doesn't exist.
     */
    public function deleteTournament(int $tournamentId): void
    {
        $gateway = new ReservationGateway();

        if (!$gateway->deleteTournament($tournamentId)) {
            throw new \DomainException("This tournament doesn't exist", 404);
        }
    }
}
