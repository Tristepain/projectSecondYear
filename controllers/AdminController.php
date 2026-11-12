<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;
use models\dal\gateways\AccountGateway;
use models\dal\gateways\InventoryGateway;
use models\dal\gateways\RoomGateway;
use models\dal\objects\Room;

final class AdminController
{
    public static function getActions(): array
    {
        return [
            // Navigation
            'view-members',
            'view-account',
            'view-room-management',
            'view-report',
            'view-inventory',
            'view-room-editor',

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
            'view-tournament',
            'create-tournament',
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

                case 'view-account':
                    $this->viewAccount();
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

                case 'view-room-editor':
                    $this->viewRoomEditor();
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
                case 'view-tournament':
                    $this->viewTournament();
                    break;

                case 'create-tournament':
                    $this->createTournament();
                    break;
                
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
                    ErrorMaker::render(404, "The requested action isn't valid");
            }

        } catch (\Throwable $e) {
            ErrorMaker::renderException($e);
        }
    }

    // Navigation

    private function viewMembers()
    {
        global $twig;

        $gateway = new AccountGateway();

        $users = $gateway->findAll();

        $newAdherents = array_values(array_filter($users, fn($u) => $u['status'] === 'pending'));
        $adherents    = array_values(array_filter($users, fn($u) => $u['status'] !== 'pending'));

        echo $twig->render('members.html', [
            "newAdherents" => $newAdherents,
            "adherents"    => $adherents,
            "nbNew"        => count($newAdherents),
            "nbMember"     => count($adherents),
            "nbAdherents"  => count($newAdherents) + count($adherents)
        ]);
    }

    private function viewAccount()
    {
    }

    private function viewRoomManagement()
    {
        global $twig;

        $gateway = new RoomGateway();

        // The database columns are snake_case, the Room object expects camelCase keys
        $rooms = array_map(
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

        echo $twig->render('room.html', [
            "rooms" => $rooms
        ]);
    }

    private function viewReport()
    {
        global $twig;

        echo $twig->render('reports.html');
    }

    private function viewRoomEditor()
    {
        global $twig;

        echo $twig->render('room-editor.html');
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
        global $params;

        $id = isset($params['id']) && $params['id'] !== null
            ? filter_var($params['id'], FILTER_VALIDATE_INT)
            : filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id === null || $id === false) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        }

        if ($id !== null && $id !== false) {
            $adminModel = new Admin();
            $deleted = $adminModel->deleteRoom($id);

            if (!$deleted) {
                ErrorMaker::render(409, "This room can't be deleted while tables or reservations are still attached to it");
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
            ErrorMaker::render(400, "Invalid inventory item data");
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
            ErrorMaker::render(400, "Invalid or missing ID");
        }

        return $id;
    }

    // Tournament

    private function viewTournament()
    {
        global $twig;
        
        $tournamentGateway = new \models\dal\gateways\TournamentGateway();
        $assemblyGateway = new \models\dal\gateways\GeneralAssemblyGateway();

        $tournaments = $tournamentGateway->findAll();
        $assemblies = $assemblyGateway->findAll();

        echo $twig->render('events.html', [
            "tournaments" => $tournaments,
            "assemblies" => $assemblies
        ]);
    }

    private function createTournament()
    {
        $gateway = new \models\dal\gateways\TournamentGateway();
        
        $name = trim((string) filter_input(INPUT_POST, 'name'));
        $format = trim((string) filter_input(INPUT_POST, 'format'));
        $date = trim((string) filter_input(INPUT_POST, 'date'));
        $startTime = trim((string) filter_input(INPUT_POST, 'start_time'));
        $duration = filter_input(INPUT_POST, 'duration', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($format === '') {
            $format = 'direct_elimination';
        }

        if ($startTime === '') {
            $startTime = '00:00';
        }

        // The form sends the date as dd/mm/yyyy: convert it to an ISO date-time for PostgreSQL
        $startDate = \DateTimeImmutable::createFromFormat('!d/m/Y H:i', "$date $startTime");
        $dateErrors = \DateTimeImmutable::getLastErrors();

        if ($startDate === false || ($dateErrors !== false && $dateErrors['warning_count'] > 0)) {
            ErrorMaker::render(400, "Invalid tournament date");
        }

        if ($name === '' || $duration === null || $duration === false) {
            ErrorMaker::render(400, "Invalid tournament data");
        }

        $gateway->insert($name, $format, $startDate->format('Y-m-d H:i:s'), $duration);

        $this->redirectToTournaments();
    }

    /**
     * Redirect to the tournament page, taking the URL prefix into account.
     */
    private function redirectToTournaments(): never
    {
        global $basePath;

        header('Location: ' . $basePath . '/admin/view-tournament');
        exit;
    }

    private function deleteTournament()
    {
        $gateway = new \models\dal\gateways\TournamentGateway();
        $id = $this->readPositiveId(INPUT_POST, 'id');

        $gateway->delete($id);

        $this->redirectToTournaments();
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
        global $basePath;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            ErrorMaker::render(405, "This action requires a POST request");
        }

        $id = $this->readPositiveId(INPUT_POST, 'id');

        $adminModel = new Admin();

        if (!$adminModel->validateMembership($id)) {
            ErrorMaker::render(500, "The membership couldn't be validated");
        }

        header('Location: ' . $basePath . '/admin/view-members');
        exit;
    }

    private function updatePermissions()
    {
    }

    private function deleteUserAccount(int $id)
    {
        $gateway = new AccountGateway();

        $this->viewMembers();
    }
}

?>
