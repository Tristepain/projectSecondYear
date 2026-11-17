<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;

use models\role\User;
use models\dal\gateways\AccountGateway;
use models\dal\gateways\InventoryGateway;
use models\dal\gateways\ReportGateway;
use models\dal\gateways\RoomGateway;
use models\dal\objects\clubElement\Room;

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
            error_log((string) $e);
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
            "nbAdherents"  => count($newAdherents) + count($adherents),
            "notifications" => $this->getNotifications()
        ]);
    }

    private function viewAccount()
    {
        global $twig, $params;

        $gateway = new AccountGateway();

        $id = isset($params['adherentId']) && $params['adherentId'] !== null
            ? filter_var($params['adherentId'], FILTER_VALIDATE_INT)
            : (int) ($_SESSION['accountId'] ?? 0);

        if ($id === null || $id === false || $id === 0) {
            ErrorMaker::render(400, "Identifiant d'adhérent invalide");
        }

        $userData = $gateway->findById($id);
        $user = !empty($userData) ? $userData[0] : null;

        if ($user === null) {
            ErrorMaker::render(404, "Adhérent non trouvé");
        }

        echo $twig->render('profile.html', [
            'user' => $user,
            'notifications' => $this->getNotifications()
        ]);
    }

    private function viewRoomManagement()
    {
        global $twig;

        $adminModel = new Admin();

        echo $twig->render('room.html', [
            "rooms" => $adminModel->findAllRooms(),
            "notifications" => $this->getNotifications()
        ]);
    }

    private function viewReport()
    {
        global $twig, $params;

        $adminModel = new Admin();
        $period = $this->readResolvedPeriod($params);

        echo $twig->render('reports.html', [
            "reports" => $adminModel->findAllReports($period),
            "resolvedPeriod" => $period,
            "notifications" => $this->getNotifications()
        ]);
    }

    private function readResolvedPeriod(array $params): string
    {
        // Optional route segment: /admin/view-report[/:period]
        if (!array_key_exists('period', $params)) {
            return Admin::DEFAULT_RESOLVED_PERIOD;
        }

        $period = Validation::validate_string($params['period'], 10);

        if ($period === null || !array_key_exists($period, Admin::RESOLVED_PERIODS)) {
            ErrorMaker::render(406, "Invalid report filter");
        }

        return $period;
    }

    private function viewRoomEditor()
    {
        global $twig;

        $gateway = new RoomGateway();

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

        echo $twig->render('room-editor.html', [
            "rooms" => $rooms,
            "notifications" => $this->getNotifications()
        ]);
    }

    /**
     * Get the unread notifications of the logged in account, displayed in the notifications panel.
     *
     * @return array The unread notifications of the account.
     */
    private function getNotifications(): array
    {
        $user = new User();

        return $user->getNotifications((int) $_SESSION['accountId']);
    }

    private function viewInventory()
    {
        global $twig;

        $adminModel = new Admin();

        echo $twig->render('inventory.html', [
            "inventory" => $adminModel->findAllInventory(),
            "notifications" => $this->getNotifications()
        ]);
    }

    // Reservation

    private function deleteReservation() // To code
    {
    }

    private function createRoom() // To code
    {
    }

    private function updateRoom() // To code
    {
    }

    private function deleteRoom()
    {
        global $params;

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

        $this->viewRoomEditor();
    }

    // Report

    private function updateReportStatus()
    {
        global $params;

        $adminModel = new Admin();

        $id = $this->readId([$params['id'] ?? null]);
        $status = Validation::validate_string($params['status'] ?? null, 30, '/^[a-z][a-z_-]*$/');

        if ($status === null || !in_array($status, ['open', 'in_progress', 'resolved'])) {
            ErrorMaker::render(406, "Invalid report status");
        }

        $adminModel->updateReportStatus($id, $status);

        $this->redirectTo('view-report');
    }

    /**
     * Send the browser back to the report page and stop the script.
     *
     * Used after a POST action so that refreshing the page does not send the form again.
     */
    private function redirectToReport()
    {
        global $basePath;

        header('Location: ' . $basePath . '/admin/view-report');
        exit;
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

    private function updateInventoryItem()
    {
        global $params;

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

    private function deleteInventoryItem()
    {
        global $params;

        $adminModel = new Admin();

        $id = $this->readId([$params['id'] ?? null]);

        if (!$adminModel->deleteInventoryItem($id)) {
            ErrorMaker::render(500, "The inventory item couldn't be deleted");
        }

        $this->redirectToInventory();
    }

    /**
     * Send the browser back to the inventory page and stop the script.
     *
     * Used after a POST action so that refreshing the page does not send the form again.
     */
    private function redirectToInventory()
    {
        global $basePath;

        header('Location: ' . $basePath . '/admin/view-inventory');
        exit;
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
     * Convert a price typed in the form to the format expected by the database.
     *
     * @param string $value It is the price, with a dot or a comma (ex. `12.5` or `12,50`).
     *
     * @return ?string The price with 2 decimals (ex. `12.50`), or `null` if it is invalid,
     *                 negative or too big for a `NUMERIC(10,2)` column.
     */
    private function parsePrice(string $value): ?string
    {
        $price = filter_var(str_replace(',', '.', $value), FILTER_VALIDATE_FLOAT);

        if ($price === false || $price < 0 || $price > 99999999.99) {
            return null;
        }

        return number_format($price, 2, '.', '');
    }

    /**
     * Convert a date typed in the form (`dd/mm/yyyy`) to the format expected by the database.
     *
     * @param string $value It is the date typed by the user.
     *
     * @return ?string The date in the `Y-m-d` format, or `null` if it is invalid
     *                 (wrong format, or a day that does not exist such as 31/02/2026).
     */
    private function parseDate(string $value): ?string
    {
        $date = \DateTime::createFromFormat('!d/m/Y', $value);

        if ($date === false || $date->format('d/m/Y') !== $value) {
            return null;
        }

        return $date->format('Y-m-d');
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
            "assemblies" => $assemblies,
            "notifications" => $this->getNotifications(),
            "currentPage" => '/admin/view-tournament'
        ]);
    }



    private function deleteTournament()
    {
        $id = Validation::validate_positive_int($_POST['id'] ?? null);

        if ($id === null) {
            ErrorMaker::renderError(400, "Invalid or missing tournament ID");
        }

        $adminModel = new Admin();

        if (!$adminModel->deleteTournament($id)) {
            ErrorMaker::renderError(500, "The tournament couldn't be deleted");
        }

        $this->redirectToTournaments();
    }

    private function redirectToTournaments(): never
    {
        global $basePath;

        header('Location: ' . $basePath . '/user/view-tournament');
        exit;
    }


    private function createGeneralAssembly() // To code
    {
    }

    private function deleteGeneralAssembly() // To code
    {
    }

    // Account

    private function updateMembershipStatus() // To code: only handles validation, rejection and putting on hold are missing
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

    private function updatePermissions() // To code
    {
    }

    private function deleteUserAccount() // To code
    {
        global $params;

        $admin = new Admin();

        $admin->deleteAccount(0);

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
