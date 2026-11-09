<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;
use models\dal\gateways\AccountGateway;
use models\dal\gateways\AdhesionGateway;
use models\dal\gateways\InventoryGateway;
use models\dal\gateways\RoomGateway;
use models\dal\objects\clubElement\Room;

final class AdminController
{
    public static function getActions(): array
    {
        return [
            // Navigation
            'view-members',
            'view-room-management',
            'view-report',
            'view-inventory',

            // Reservation
            'delete-reservation',
            'create-room',
            'update-room',
            'delete-room',

            // Report
            'update-report-status',
            'create-inventory-item',
            'update-inventory-item',
            'delete-inventory-item',

            // Tournament
            'delete-tournament',
            'create-general-assembly',
            'delete-general-assembly',

            // Account
            'update-membership-status',
            'update-permissions',
            'delete-user-account',
        ];
    }

    public static function defaultAction(): string
    {
        return 'view-members';
    }

    public function __construct()
    {
        global $action;

        if ($action === null || $action === '') {
            $action = self::defaultAction();

        }

        try {
            switch ($action) {

                // Navigation
                case 'view-members':
                    $this->viewMembers();
                    break;

                case 'view-room-management':
                    $this->viewRoomManagement();
                    break;

                case 'view-report':
                    $this->viewReport();
                    break;

                case 'view-inventory':
                    $this->viewInventory();
                    break;

                // Reservation
                case 'delete-reservation':
                    $this->deleteReservation();
                    break;

                case 'create-room':
                    $this->createRoom();
                    break;

                case 'update-room':
                    $this->updateRoom();
                    break;

                case 'delete-room':
                    $this->deleteRoom();
                    break;

                // Report
                case 'update-report-status':
                    $this->updateReportStatus();
                    break;

                case 'create-inventory-item':
                    $this->createInventoryItem();
                    break;

                case 'update-inventory-item':
                    $this->updateInventoryItem();
                    break;

                case 'delete-inventory-item':
                    $this->deleteInventoryItem();
                    break;

                // Tournament
                case 'delete-tournament':
                    $this->deleteTournament();
                    break;

                case 'create-general-assembly':
                    $this->createGeneralAssembly();
                    break;

                case 'delete-general-assembly':
                    $this->deleteGeneralAssembly();
                    break;

                // Account
                case 'update-membership-status':
                    $this->updateMembershipStatus();
                    break;

                case 'update-permissions':
                    $this->updatePermissions();
                    break;

                case 'delete-user-account':
                    $this->deleteUserAccount();
                    break;

                default:
                    ErrorController::render(404, "The requested action isn't valid");
            }

        } catch (\Throwable $e) {
            ErrorController::renderException($e);
        }
    }

    // Access

    /**
     * Stop the action with a 403 error if the logged in account isn't an admin.
     */
    private function requireAdmin(): void
    {
        if (!Admin::isAdmin()) {
            ErrorController::render(403, "You don't have permission to access this page");
        }
    }

    // Navigation

    private function viewMembers()
    {
        global $twig;

        $this->requireAdmin();

        $accountGateway = new AccountGateway();
        $adhesionGateway = new AdhesionGateway();

        $users = $accountGateway->findAll();
        $pendingIds = $adhesionGateway->findAccountIdsByState('pending');

        $isPending = fn(array $u) => in_array((int) $u['account_id'], $pendingIds, true);

        $newAdherents = array_values(array_filter($users, $isPending));
        $adherents    = array_values(array_filter($users, fn($u) => !$isPending($u)));

        echo $twig->render('members.html', [
            "newAdherents" => $newAdherents,
            "adherents"    => $adherents,
            "nbNew"        => count($newAdherents),
            "nbMember"     => count($adherents),
            "nbAdherents"  => count($newAdherents) + count($adherents)
        ]);
    }

    private function viewRoomManagement()
    {
        global $twig;

        // Placeholder rooms until the room table is filled
        $rooms = [
            new Room(['id' => 1, 'name' => 'Salle Principale', 'street' => '12 rue des Billards', 'city' => 'Clermont-Ferrand', 'postalCode' => '63000', 'clubId' => 1]),
            new Room(['id' => 2, 'name' => 'Salle Annexe', 'street' => '14 rue des Billards', 'city' => 'Clermont-Ferrand', 'postalCode' => '63000', 'clubId' => 1])
        ];
        echo $twig->render('room.html', [
            "rooms" => $rooms
        ]);
    }

    private function viewReport()
    {
    }

    private function viewInventory()
    {
        global $twig;

        $gateway = new InventoryGateway();

        $inventory = $gateway->findAll();

        echo $twig->render('inventory.html', [
            "inventory" => $inventory
        ]);
    }

    // Reservation

    private function deleteReservation()
    {
    }

    private function createRoom()
    {
    }

    private function updateRoom()
    {
    }

    private function deleteRoom()
    {
        $gateway = new RoomGateway();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            try {
                $deleted = $gateway->delete($id);
            } catch (\PDOException $e) {
                // Foreign key constraint: tables or reservations are still attached to the room
                $deleted = false;
            }

            if (!$deleted) {
                ErrorController::render(409, "This room can't be deleted while tables or reservations are still attached to it");
            }
        }

        $this->viewRoomManagement();
    }

    // Report

    private function updateReportStatus()
    {
    }

    private function createInventoryItem()
    {
        $gateway = new InventoryGateway();

        $item = $this->readInventoryItemInput();

        $gateway->insert($item['name'], $item['category'], $item['remaining_quantity'], $item['minimum_quantity']);

        $this->viewInventory();
    }

    private function updateInventoryItem()
    {
        $gateway = new InventoryGateway();

        $id = $this->readPositiveId(INPUT_POST, 'inventory_id');
        $item = $this->readInventoryItemInput();

        $gateway->update($id, $item['name'], $item['category'], $item['remaining_quantity'], $item['minimum_quantity']);

        $this->viewInventory();
    }

    private function deleteInventoryItem()
    {
        $gateway = new InventoryGateway();

        $id = $this->readPositiveId(INPUT_GET, 'id');

        $gateway->delete($id);

        $this->viewInventory();
    }

    /**
     * Read and validate the inventory item fields sent by the inventory form.
     *
     * @return array The `name`, `category`, `remaining_quantity` and `minimum_quantity` values.
     */
    private function readInventoryItemInput(): array
    {
        $name = trim((string) filter_input(INPUT_POST, 'name'));
        $category = trim((string) filter_input(INPUT_POST, 'category'));
        $remainingQuantity = $this->readQuantity('remaining_quantity', null);
        $minimumQuantity = $this->readQuantity('minimum_quantity', 0);

        if ($name === '' || $category === '' || $remainingQuantity === null || $minimumQuantity === null) {
            ErrorController::render(400, "Invalid inventory item data");
        }

        return [
            'name' => $name,
            'category' => $category,
            'remaining_quantity' => $remainingQuantity,
            'minimum_quantity' => $minimumQuantity,
        ];
    }

    /**
     * Read a non negative quantity from the POST data.
     *
     * @param string $field It is the name of the form field.
     * @param ?int $default It is the value used when the field is empty.
     *
     * @return ?int The quantity, or `null` if the value is invalid.
     */
    private function readQuantity(string $field, ?int $default): ?int
    {
        $value = trim((string) filter_input(INPUT_POST, $field));

        if ($value === '') {
            return $default;
        }

        $quantity = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

        return $quantity === false ? null : $quantity;
    }

    /**
     * Read a positive ID from the request, or stop the action with a 400 error.
     *
     * @param int $type It is the input source (`INPUT_GET` or `INPUT_POST`).
     * @param string $field It is the name of the parameter.
     *
     * @return int The ID.
     */
    private function readPositiveId(int $type, string $field): int
    {
        $id = filter_input($type, $field, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id === null || $id === false) {
            ErrorController::render(400, "Invalid or missing ID");
        }

        return $id;
    }

    // Tournament

    private function deleteTournament()
    {
    }

    private function createGeneralAssembly()
    {
    }

    private function deleteGeneralAssembly()
    {
    }

    // Account

    private function updateMembershipStatus() // WARNING: only handles validation, rejection and putting on hold are missing
    {
        $this->requireAdmin();

        $gateway = new AdhesionGateway();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            $gateway->validate($id);
        }

        $this->viewMembers();
    }

    private function updatePermissions()
    {
    }

    private function deleteUserAccount()
    {
        $this->requireAdmin();

        $gateway = new AccountGateway();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            $gateway->deletePending($id);
        }

        $this->viewMembers();
    }
}

?>
