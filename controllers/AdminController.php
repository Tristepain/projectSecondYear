<?php

declare(strict_types=1);

namespace controllers;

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

    public function __construct()
    {
        global $action, $errors;

        $errors = $errors ?? [];

        if ($action === null || $action === '') {
            $action = 'view-members';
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
                    http_response_code(404);
                    $errors[] = 'Not Found';
                    require(__DIR__ . '/../view/error.html');
                    break;
            }

        } catch (\Exception $e) {
            http_response_code(500);
            error_log($e->getMessage());
            $errors[] = $e->getMessage();
            require(__DIR__ . '/../view/error.html');
        }
    }

    // Navigation

    private function viewMembers(): void
    {
        global $twig;

        $this->requireAdmin();

        $gateway = new UserGateway();

        $users = $gateway->findAll();

        $newAdherents = array_values(array_filter($users, fn($u) => $u->isPending()));
        $adherents    = array_values(array_filter($users, fn($u) => !$u->isPending()));

        echo $twig->render('adherents.html', [
            "newAdherents" => $newAdherents,
            "adherents"    => $adherents,
            "nbNew"        => count($newAdherents),
            "nbMember"     => count($adherents),
            "nbAdherents"  => count($newAdherents) + count($adherents)
        ]);
    }

    private function viewRoomManagement(): void
    {
        global $twig;

        require_once __DIR__ . '/../modeles/room.php';

        // En attendant la BDD, on simule des salles en dur :
        $rooms = [
            new \Room(1, 'Salle Principale', 'Clermont-Ferrand', '12 rue des Billards', 63000),
            new \Room(2, 'Salle Annexe', 'Clermont-Ferrand', '14 rue des Billards', 63000)
        ];
        echo $twig->render('room.html', [
            "rooms" => $rooms
        ]);
    }

    private function viewReport(): void
    {
    }

    private function viewInventory(): void
    {
        global $twig, $basePath;

        $gateway = new InventoryGateway();

        $inventory = $gateway->findAllItems();

        echo $twig->render('inventory.html', [
            "inventory" => $inventory,
            "basePath" => $basePath
        ]);
    }

    // Reservation

    private function deleteReservation(): void
    {
    }

    private function createRoom(): void
    {
    }

    private function updateRoom(): void
    {
    }

    private function deleteRoom(): void
    {
        $gateway = new RoomGateway();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            try {
                $deleted = $gateway->delete($id);
            } catch (\PDOException $e) {
                // Contrainte de clé étrangère : tables ou réservations encore rattachées
                $deleted = false;
            }

            if (!$deleted) {
                http_response_code(409);
                echo 'Impossible de supprimer cette salle : des tables ou des réservations y sont encore rattachées.';
                exit;
            }
        }

        $this->viewRoomManagement();
    }

    // Report

    private function updateReportStatus(): void
    {
    }

    private function createInventoryItem(): void
    {
        $gateway = new InventoryGateway();

        $name = $_POST['name'] ?? null;
        $category = $_POST['category'] ?? null;
        $remaining_quantity = $_POST['remaining_quantity'] ?? null;
        $minimum_quantity = $_POST['minimum_quantity'] ?? null;

        $gateway->insertItem($name, $category, $remaining_quantity, $minimum_quantity);

        $this->viewInventory();
    }

    private function updateInventoryItem(): void
    {
        $gateway = new InventoryGateway();

        $id = $_POST['stock_id'] ?? null;
        $name = $_POST['name'] ?? null;
        $category = $_POST['category'] ?? null;
        $remaining_quantity = $_POST['remaining_quantity'] ?? null;
        $minimum_quantity = $_POST['minimum_quantity'] ?? null;

        $gateway->updateItem($id, $name, $category, $remaining_quantity, $minimum_quantity);

        $this->viewInventory();
    }

    private function deleteInventoryItem(): void
    {
        $gateway = new InventoryGateway();

        $id = $_GET['id'] ?? null;

        $gateway->deleteItem($id);

        $this->viewInventory();
    }

    // Tournament

    private function deleteTournament(): void
    {
    }

    private function createGeneralAssembly(): void
    {
    }

    private function deleteGeneralAssembly(): void
    {
    }

    // Account

    private function updateMembershipStatus(): void // ATTENTION : Gère seulement les validation, manque les refus et mise en attente
    {
        $this->requireAdmin();

        $gateway = new UserGateway();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            $gateway->validate($id);
        }

        $this->viewMembers();
    }

    private function updatePermissions(): void
    {
    }

    private function deleteUserAccount(): void
    {
        $this->requireAdmin();

        $gateway = new UserGateway();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            $gateway->deletePending($id);
        }

        $this->viewMembers();
    }
}

?>
