<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;
use models\dal\gateways\AccountGateway;
use models\dal\gateways\InventoryGateway;
use models\dal\gateways\RoomGateway;
use models\dal\database\clubElement\Room;
use PDOException;
use Exception;

final class AdminController
{
    private Admin $modelAdmin = new Admin();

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
        global $action, $errors, $con;

        $errors = $errors ?? [];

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
                    http_response_code(404);
                    $errors[] = "The requested action isn't valid";
                    require(__DIR__ . '/../views/error.html');
                    exit;
            }

        } catch (\Throwable $e) {
            http_response_code(500);
            error_log($e->getMessage());
            $errors[] = "Internal server error";
            require(__DIR__ . '/../views/error.html');
            exit;

        }
    }

    // Navigation

    private function viewMembers()
    {
        global $twig, $con;

        $this->requireAdmin();

        $gateway = new AccountGateway($con);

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

    private function viewRoomManagement()
    {
        global $twig;

        // En attendant la BDD, on simule des salles en dur :
        $rooms = [
            new Room(1, 'Salle Principale', 'Clermont-Ferrand', '12 rue des Billards', 63000),
            new Room(2, 'Salle Annexe', 'Clermont-Ferrand', '14 rue des Billards', 63000)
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
        global $twig, $basePath, $con;

        $gateway = new InventoryGateway($con);

        $inventory = $gateway->findAllItems();

        echo $twig->render('inventory.html', [
            "inventory" => $inventory,
            "basePath" => $basePath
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
        global $con;
        $gateway = new RoomGateway($con);

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            try {
                $deleted = $gateway->delete($id);
            } catch (PDOException $e) {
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

    private function updateReportStatus()
    {
    }

    private function createInventoryItem()
    {
        global $con;
        $gateway = new InventoryGateway($con);

        $name = $_POST['name'] ?? null;
        $category = $_POST['category'] ?? null;
        $remaining_quantity = $_POST['remaining_quantity'] ?? null;
        $minimum_quantity = $_POST['minimum_quantity'] ?? null;

        $gateway->insertItem($name, $category, $remaining_quantity, $minimum_quantity);

        $this->viewInventory();
    }

    private function updateInventoryItem()
    {
        global $con;
        $gateway = new InventoryGateway($con);

        $id = $_POST['stock_id'] ?? null;
        $name = $_POST['name'] ?? null;
        $category = $_POST['category'] ?? null;
        $remaining_quantity = $_POST['remaining_quantity'] ?? null;
        $minimum_quantity = $_POST['minimum_quantity'] ?? null;

        $gateway->updateItem($id, $name, $category, $remaining_quantity, $minimum_quantity);

        $this->viewInventory();
    }

    private function deleteInventoryItem()
    {
        global $con;
        $gateway = new InventoryGateway($con);

        $id = $_GET['id'] ?? null;

        $gateway->deleteItem($id);

        $this->viewInventory();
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

    private function updateMembershipStatus() // ATTENTION : Gère seulement les validation, manque les refus et mise en attente
    {
        global $con;
        $this->requireAdmin();

        $gateway = new AccountGateway($con);

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            $gateway->validate($id);
        }

        $this->viewMembers();
    }

    private function updatePermissions()
    {
    }

    private function deleteUserAccount(int $id)
    {
        try
        {
            
            if(!$this->requireAdmin())
            {
                throw new Exception("403 Forbidden access");
            }


            $this->viewMembers();
        }
        catch(PDOException $e)
        {
            $this->viewErrorPage();
        }
        catch(Exception $e)
        {
            $this->viewErrorPage();
        }
    }

    private function viewErrorPage()
    {
        global $dVueErreur, $views;
        require(__DIR__.$views["error"]);
    }

    private function requireAdmin() : bool
    {
        if (!isset($_SESSION['user'])) 
        {
            $this->viewErrorPage();
        }
        return $_SESSION['user']->isAdmin();

    }
}

?>
