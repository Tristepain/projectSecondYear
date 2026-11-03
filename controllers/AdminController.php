<?php

namespace controllers;

use gateways\InventoryGateway;
use gateways\ReportGateway;
use gateways\UserGateway;
use gateways\RoomGateway;

class AdminController {

     public static function getActions(): array {
        $adminActions = [
            'goToInventory',
            'goToRoom',
            'goToAdherents',
            'goToSignalements',
            'goToReservations',

            'drawSalle',
            'createSalle',
            'updateSalle',
            'RemoveSalle',
            'removeSalle',
            'addTable',
            'updateTable',
            'removeTable',

            'validateAdherent',
            'removeAdherent',
            'updateDroitsUser',
            'deleteUser',

            'addItem',
            'updateItem',
            'deleteItem',

            'getSignalement',
            'validateSignalement',
            'removeSignalement',

            'getReservation',
            'removeReservation',
            'deleteAG',
        ];

        // if (is_callable('parent::getActions')) {
        //     return array_merge(parent::getActions(), $adminActions);
        // }
        return $adminActions;
    }

    public function __construct() {
        $action = $_GET['action'];

        switch ($action) {
            // --- Navigation vers les pages ---
            case 'goToInventory':
                $this->goToInventory();
                break;
            case 'goToRoom':
                $this->goToRoom();
                break;
            case 'goToAdherents':
                $this->goToAdherents();
                break;
            case 'goToSignalements':
                $this->goToSignalements();
                break;
            case 'goToReservations':
                $this->goToReservations();
                break;

            case 'createSalle':
            case 'drawSalle':
                $this->drawSalle();
                break;
            case 'updateSalle':
                $this->updateSalle();
                break;
            case 'removeSalle':
            case 'RemoveSalle':
                $this->RemoveSalle();
                break;
            case 'addTable':
                $this->addTable();
                break;
            case 'updateTable':
                $this->updateTable();
                break;
            case 'removeTable':
                $this->removeTable();
                break;

            case 'validateAdherent':
                $this->validateAdherent();
                break;
            case 'removeAdherent':
                $this->removeAdherent();
                break;
            case 'updateDroitsUser':
                $this->updateDroitsUser();
                break;
            case 'deleteUser':
                $this->deleteUser();
                break;
            // --- Inventaire (Maxime) ---
            case 'addItem':
                $this->addItem();
                break;
            case 'updateItem':
                $this->updateItem();
                break;
            case 'deleteItem':
                $this->deleteItem();
                break;
            // --- Signalements (Maxime) ---
            case 'goToSignalement':
                $this->goToSignalements();
                break;
            case 'changeReportState':
                $this->changeReportState();
                break;
            case 'validateSignalement':
                $this->validateSignalement();
                break;
            case 'removeSignalement':
                $this->removeSignalement();
                break;
            // --- Réservations & AG ---
            case 'getReservation':
                $this->getReservation();
                break;
            case 'removeReservation':
                $this->removeReservation();
                break;
            case 'deleteAG':
                $this->deleteAG();
                break;
            default:
                if ($action === null || $action === '') {
                    $this->goToRoom();
                }
                // else {
                //     parent::__construct();
                // }
                break;
        }
    }

    /** Bloque l'accès si l'utilisateur connecté n'est pas admin. */
    private function requireAdmin(): void {
        $userId = $_SESSION['user_id'] ?? null;
        $current = $userId !== null ? (new UserGateway())->findById((int) $userId) : null;

        if ($current === null || !$current->isAdmin()) {
            http_response_code(403);
            echo 'Accès refusé : droits administrateur requis.';
            exit;
        }
    }

    public function goToInventory(): void {
        global $twig, $basePath;

        $gateway = new InventoryGateway();

        $inventory = $gateway->findAllItems();

        echo $twig->render('inventory.html', [
            "inventory" => $inventory,
            "basePath" => $basePath
        ]);
    }

    /* public function goToRoom(): void {
        global $twig;

        $gateway = new RoomGateway();

        $rooms = $gateway->findAllTables();

        echo $twig->render('rooms.html', [
            "rooms" => $rooms
        ]);
    } */

    public function goToRoom(): void { //lorsqu'on aura la base de données, on utiliseras la fonction goToRoom jute au dessus
        global $twig, $basePath;
        require_once __DIR__ . '/../modeles/room.php';
        // Si la session n'a pas encore de salles, on l'initialise avec nos 2 salles :
        if (!isset($_SESSION['rooms']) || (isset($_SESSION['rooms'][1]) && is_a($_SESSION['rooms'][1], '__PHP_Incomplete_Class'))) {
            $_SESSION['rooms'] = [
                1 => new \Room(1, 'Salle Principale', 'Clermont-Ferrand', '12 rue des Billards', 63000),
                2 => new \Room(2, 'Salle Annexe', 'Clermont-Ferrand', '14 rue des Billards', 63000)
            ];
        }
        echo $twig->render('room.html', [
            "basePath" => $basePath,
            "rooms" => array_values($_SESSION['rooms'])
        ]);
    }

    public function addItem(): void {
        $gateway = new InventoryGateway();

        $name = $_POST['name'] ?? null;
        $category = $_POST['category'] ?? null;
        $remaining_quantity = $_POST['remaining_quantity'] ?? null;
        $minimum_quantity = $_POST['minimum_quantity'] ?? null;

        $gateway->insertItem($name, $category, $remaining_quantity, $minimum_quantity);

        $this->goToInventory();
    }

    public function updateItem(): void {
        $gateway = new InventoryGateway();

        $id = $_POST['stock_id'] ?? null;
        $name = $_POST['name'] ?? null;
        $category = $_POST['category'] ?? null;
        $remaining_quantity = $_POST['remaining_quantity'] ?? null;
        $minimum_quantity = $_POST['minimum_quantity'] ?? null;

        $gateway->updateItem($id, $name, $category, $remaining_quantity, $minimum_quantity);

        $this->goToInventory();
    }

    public function deleteItem(): void {
        $gateway = new InventoryGateway();

        $id = $_GET['id'] ?? null;

        $gateway->deleteItem($id);

        $this->goToInventory();
    }

    public function goToAdherents() //Adhérents
    {
        global $twig;

        // $this->requireAdmin();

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

    public function validateAdherent(): void {
        // $this->requireAdmin();

        $gateway = new UserGateway();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            $gateway->validate($id);
        }

        $this->goToAdherents();
    }

    public function removeAdherent(): void {
        // $this->requireAdmin();

        $gateway = new UserGateway();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        var_dump($id);

        if ($id !== null && $id !== false) {
            $gateway->deletePending($id);
        }

        $this->goToAdherents();
    }

    public function goToSignalements() {
        global $twig, $basePath;

        $gateway = new ReportGateway();
        $reports = $gateway->findAllReports();

        echo $twig->render('reports.html', [
            'reports' => $reports,
            'basePath' => $basePath
        ]);
    }

    public function changeReportState() {
        $gateway = new ReportGateway();

        $id = $_GET['id'] ?? null;
        $state = $_GET['state'] ?? null;

        $gateway->updateReportState($id, $state);

        $this->goToSignalements();
    }

    public function removeSignalement() {
        $gateway = new ReportGateway();

        $id = $_GET['report_id'] ?? null;

        $gateway->removeReport($id);

        $this->goToSignalements();
    }

    public function validateSignalement() {
        $gateway = new ReportGateway();

        $id = $_GET['report_id'] ?? null;

        $gateway->validateReport($id);

        $this->goToSignalements();
    }

    public function getSignalement() //Maxime
    {}

    public function goToReservations() //Houari
    {}

    public function getReservation() //Houari
    {}

    public function removeReservation() //Houari
    {}

    public function addTable() //Victor
    {}

    public function updateTable() //Victor
    {}

    public function removeTable() //Victor
    {}

    public function drawSalle() //Victor
    {}

    public function updateSalle() //Victor
    {}

    public function RemoveSalle() //Victor
    {
        //$this->requireAdmin();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id !== null && $id !== false) {
            // 1. Retrait de la session (pour vos tests immédiats)
            if (isset($_SESSION['rooms'][$id])) {
                unset($_SESSION['rooms'][$id]);
            }
            // 2. Suppression en base de données (fonctionnera dès que MySQL sera allumé)
            try {
                $gateway = new RoomGateway();
                $deleted = $gateway->delete($id);
                if (!$deleted) {
                    http_response_code(409);
                    echo 'Impossible de supprimer cette salle : des tables ou des réservations y sont encore rattachées.';
                    exit;
                }
            } catch (\PDOException $e) {
                // En attendant la création de la BDD, on ignore l'absence de MySQL
            }
        }
        $this->goToRoom();
    }
}
