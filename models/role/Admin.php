<?php

declare(strict_types=1);

namespace models\role;

use models\dal\gateways\AccountGateway;
use models\dal\gateways\GeneralAssemblyGateway;
use models\dal\gateways\InventoryGateway;
use models\dal\gateways\PurchaseGateway;
use models\dal\gateways\ReportGateway;
use models\dal\gateways\RoomGateway;
use models\dal\gateways\TournamentGateway;
use models\dal\objects\clubElement\Room;

final class Admin
{
    /**
     * ID of the club that owns the new inventory items. The application manage only one club, for now :)
     */
    private const CLUB_ID = 1;

    public static function isAdmin(): bool
    {
        if (!isset($_SESSION['accountId'])) {
            return false;
        }

        $g = new AccountGateway();

        return $g->isAdmin((int) $_SESSION['accountId']);
    }

    // Members

    public function getMembers(): array
    {
        $gateway = new AccountGateway();

        $users = $gateway->findAll();

        $newAdherents = array_values(array_filter($users, fn($u) => $u['status'] === 'pending'));
        $adherents    = array_values(array_filter($users, fn($u) => $u['status'] !== 'pending'));

        return [
            "newAdherents" => $newAdherents,
            "adherents"    => $adherents,
            "nbNew"        => count($newAdherents),
            "nbMember"     => count($adherents),
            "nbAdherents"  => count($newAdherents) + count($adherents)
        ];
    }

    public function getMemberById(int $id) {
        $gateway = new AccountGateway();

        $data = $gateway->findById($id);
        $user = !empty($data) ? $data[0] : null;

        return $user;
    }

    public function validateMembership(int $id): bool
    {
        $gateway = new AccountGateway();

        return $gateway->validate($id);
    }

    public function deleteUserAccount(int $id): bool
    {
        $gateway = new AccountGateway();
        
        if (!$gateway->isAdmin($id))
        {
            $gateway->deleteAccount($id);
            return true;
        }
        return false;
    }

    // Rooms

    public function findAllRooms(): array
    {
        $gateway = new RoomGateway();

        // The database columns are snake_case, the Room object expects camelCase keys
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
        $tournamentGateway = new TournamentGateway();
        $assemblyGateway = new GeneralAssemblyGateway();

        return [
            "tournaments" => $tournamentGateway->findAll(),
            "assemblies"  => $assemblyGateway->findAll()
        ];
    }

    public function createTournament(string $name, string $format, string $startDate, int $duration): void
    {
        $gateway = new TournamentGateway();

        $gateway->insert($name, $format, $startDate, $duration);
    }

    public function deleteTournament(int $id): void
    {
        $gateway = new TournamentGateway();

        $gateway->delete($id);
    }
}

?>
