<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;
use config\Validation;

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
        global $action, $params;

        // The action and the route parameters come from the URL: check them before using them
        if ($action === null || $action === '') {
            $action = self::defaultAction();
        } elseif (Validation::validate_string($action, 50, '/^[a-z]+(-[a-z]+)*$/') === null) {
            ErrorMaker::render(400, "Invalid action");
        }

        if (!is_array($params)) {
            $params = [];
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
                    $this->deleteRoom($params);
                    break;

                // Report
                case 'update-report-status':
                    $this->updateReportStatus($params);
                    break;

                case 'create-inventory-item':
                    $this->createInventoryItem();
                    break;

                case 'update-inventory-item':
                    $this->updateInventoryItem($params);
                    break;

                case 'delete-inventory-item':
                    $this->deleteInventoryItem($params);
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
                    $this->deleteUserAccount($params);
                    break;

                default:
                    ErrorMaker::render(404, "The requested action isn't valid");
            }

        } catch (\Throwable $e) {
            error_log((string) $e);
            ErrorMaker::renderException($e);
        }
    }

    // Navigation

    private function viewMembers()
    {
        global $twig;

        $adminModel = new Admin();

        echo $twig->render('members.html', $adminModel->getMembers());
    }

    private function viewAccount()
    {
    }

    private function viewRoomManagement()
    {
        global $twig;

        $adminModel = new Admin();

        echo $twig->render('room.html', [
            "rooms" => $adminModel->findAllRooms()
        ]);
    }

    private function viewReport()
    {
        global $twig;

        $adminModel = new Admin();

        echo $twig->render('reports.html', [
            "reports" => $adminModel->findAllReports()
        ]);
    }

    private function viewRoomEditor()
    {
        global $twig;

        echo $twig->render('room-editor.html');
    }

    private function viewInventory()
    {
        global $twig;

        $adminModel = new Admin();

        echo $twig->render('inventory.html', [
            "inventory" => $adminModel->findAllInventory()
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

    private function deleteRoom(array $params)
    {
        // The ID is looked for in the route, then in the POST data, then in the query string
        $id = $this->readId([
            $params['id'] ?? null,
            $this->readInput(INPUT_POST, 'id'),
            $this->readInput(INPUT_GET, 'id'),
        ]);

        $adminModel = new Admin();

        if (!$adminModel->deleteRoom($id)) {
            ErrorMaker::render(409, "This room can't be deleted while tables or reservations are still attached to it");
        }

        $this->viewRoomManagement();
    }

    // Report

    private function updateReportStatus(array $params)
    {
        $adminModel = new Admin();

        $id = $this->readId([$params['id'] ?? null]);
        $status = Validation::validate_string($params['status'] ?? null, 30, '/^[a-z][a-z_-]*$/');

        if ($status === null) {
            ErrorMaker::render(400, "Invalid report status");
        }

        $adminModel->updateReportStatus($id, $status);

        $this->redirectTo('view-report');
    }

    // Inventory

    private function createInventoryItem()
    {
        $adminModel = new Admin();

        $item = $this->readInventoryItemInput(true);

        $created = $adminModel->createInventoryItem(
            $item['name'],
            $item['category'],
            $item['remaining_quantity'],
            $item['minimum_quantity'],
            $item['price'],
            $item['purchase_date']
        );

        if (!$created) {
            ErrorMaker::render(500, "The inventory item couldn't be created");
        }

        $this->redirectTo('view-inventory');
    }

    private function updateInventoryItem(array $params)
    {
        $adminModel = new Admin();

        $id = $this->readId([$params['id'] ?? null]);
        $item = $this->readInventoryItemInput();

        $updated = $adminModel->updateInventoryItem(
            $id,
            $item['name'],
            $item['category'],
            $item['remaining_quantity'],
            $item['minimum_quantity']
        );

        if (!$updated) {
            ErrorMaker::render(500, "The inventory item couldn't be updated");
        }

        $this->redirectTo('view-inventory');
    }

    private function deleteInventoryItem(array $params)
    {
        $adminModel = new Admin();

        $id = $this->readId([$params['id'] ?? null]);

        if (!$adminModel->deleteInventoryItem($id)) {
            ErrorMaker::render(500, "The inventory item couldn't be deleted");
        }

        $this->redirectTo('view-inventory');
    }

    /**
     * Read and validate the inventory item fields sent by the inventory form.
     *
     * @param bool $isCreation If `true`, the purchase fields (`price` and `purchase_date`) are also read
     *                         and the remaining quantity must be at least 1.
     *
     * @return array The `name`, `category`, `remaining_quantity` and `minimum_quantity` values,
     *               plus `price` and `purchase_date` (format `Y-m-d`) when creating an item.
     */
    private function readInventoryItemInput(bool $isCreation = false): array
    {
        $name = Validation::validate_string($this->readInput(INPUT_POST, 'name'), 150);
        $category = Validation::validate_string($this->readInput(INPUT_POST, 'category'), 100);

        // A new item is created with a purchase, and a purchase needs a positive quantity
        $remainingQuantity = Validation::validate_int(
            $this->readInput(INPUT_POST, 'remaining_quantity'),
            $isCreation ? 1 : 0,
            Validation::INT_MAX
        );

        // The minimum quantity is optional and 0 by default
        $minimumInput = Validation::validate_string($this->readInput(INPUT_POST, 'minimum_quantity'));
        $minimumQuantity = $minimumInput === null ? 0 : Validation::validate_int($minimumInput, 0, Validation::INT_MAX);

        if ($name === null || $category === null || $remainingQuantity === null || $minimumQuantity === null) {
            ErrorMaker::render(400, "Invalid inventory item data");
        }

        $item = [
            'name' => $name,
            'category' => $category,
            'remaining_quantity' => $remainingQuantity,
            'minimum_quantity' => $minimumQuantity,
        ];

        if ($isCreation) {
            $price = Validation::validate_price($this->readInput(INPUT_POST, 'price'));
            $purchaseDate = Validation::validate_date($this->readInput(INPUT_POST, 'purchase_date'));

            if ($price === null || $purchaseDate === null) {
                ErrorMaker::render(400, "Invalid purchase data");
            }

            $item['price'] = $price;
            $item['purchase_date'] = $purchaseDate;
        }

        return $item;
    }

    // Tournament

    private function viewTournament()
    {
        global $twig;

        $adminModel = new Admin();

        echo $twig->render('events.html', $adminModel->getEvents());
    }

    private function createTournament()
    {
        $adminModel = new Admin();

        $name = Validation::validate_string($this->readInput(INPUT_POST, 'name'), 150);
        $duration = Validation::validate_int($this->readInput(INPUT_POST, 'duration'), 1, Validation::INT_MAX);

        // The format and the start time are optional
        $formatInput = Validation::validate_string($this->readInput(INPUT_POST, 'format'));
        $format = $formatInput === null ? 'direct_elimination' : Validation::validate_string($formatInput, 50);

        $timeInput = Validation::validate_string($this->readInput(INPUT_POST, 'start_time'));
        $startDate = Validation::validate_datetime($this->readInput(INPUT_POST, 'date'), $timeInput ?? '00:00');

        if ($startDate === null) {
            ErrorMaker::render(400, "Invalid tournament date");
        }

        if ($name === null || $format === null || $duration === null) {
            ErrorMaker::render(400, "Invalid tournament data");
        }

        $adminModel->createTournament($name, $format, $startDate, $duration);

        $this->redirectTo('view-tournament');
    }

    private function deleteTournament()
    {
        $adminModel = new Admin();

        $id = $this->readId([$this->readInput(INPUT_POST, 'id')]);

        $adminModel->deleteTournament($id);

        $this->redirectTo('view-tournament');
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
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            ErrorMaker::render(405, "This action requires a POST request");
        }

        $adminModel = new Admin();

        $id = $this->readId([$this->readInput(INPUT_POST, 'id')]);

        if (!$adminModel->validateMembership($id)) {
            ErrorMaker::render(500, "The membership couldn't be validated");
        }

        $this->redirectTo('view-members');
    }

    private function updatePermissions()
    {
    }

    private function deleteUserAccount(array $params)
    {
        $adminModel = new Admin();

        $id = $this->readId([
            $params['id'] ?? null,
            $this->readInput(INPUT_POST, 'id'),
        ]);

        $adminModel->deleteUserAccount($id);

        $this->redirectTo('view-members');
    }

    // Input and output helpers

    /**
     * Read a text value sent by the user, without changing it.
     *
     * @param int $type It is the input source (`INPUT_GET` or `INPUT_POST`).
     * @param string $field It is the name of the parameter.
     *
     * @return ?string The raw text, or `null` if the parameter is missing or is not a text
     *                 (ex. `name[]=x` sends an array).
     */
    private function readInput(int $type, string $field): ?string
    {
        $value = filter_input($type, $field, FILTER_UNSAFE_RAW);

        return is_string($value) ? $value : null;
    }

    /**
     * Return the first valid ID among the given values, or stop the action with a 400 error.
     *
     * @param array $values It is the raw values to try, by order of priority.
     *
     * @return int A positive ID that fits in a PostgreSQL `INTEGER`.
     */
    private function readId(array $values): int
    {
        foreach ($values as $value) {
            $id = Validation::validate_int($value, 1, Validation::INT_MAX);

            if ($id !== null) {
                return $id;
            }
        }

        ErrorMaker::render(400, "Invalid or missing ID");
    }

    /**
     * Send the browser to an admin page and stop the script.
     *
     * Used after a POST action so that refreshing the page does not send the form again.
     *
     * @param string $page It is the admin action to go to (ex. `view-inventory`).
     */
    private function redirectTo(string $page): never
    {
        global $basePath;

        header('Location: ' . $basePath . '/admin/' . $page);
        exit;
    }
}

?>
