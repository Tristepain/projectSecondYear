<?php

namespace controllers;

use gateways\InventoryGateway;
use gateways\UserGateway;
use gateways\RoomGateway;

class AdminController extends UserController {
    public function __construct() {}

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
        global $twig;

        $gateway = new InventoryGateway();

        $inventory = $gateway->findAllItems();

        echo $twig->render('inventory.html', [
            "inventory" => $inventory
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

    public function addItem(): void {
        $gateway = new InventoryGateway();

        $name = $_POST['name'];
        $category = $_POST['category'];
        $remaining_quantity = $_POST['remaining_quantity'];
        $minimum_quantity = $_POST['minimum_quantity'];

        $gateway->insertItem($name, $category, $remaining_quantity, $minimum_quantity);

        $this->goToInventory();
    }

    public function updateItem(): void {
        $gateway = new InventoryGateway();

        $name = $_POST['id'];
    }

    public function deleteItem(): void {
        $gateway = new InventoryGateway();

        $id = $_GET['id'];

        $gateway->deleteItem($id);

        $this->goToInventory();
    }

    public function goToAdherents() //Adhérents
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

    public function validateAdherent(): void {
        $this->requireAdmin();

        $gateway = new UserGateway();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            $gateway->validate($id);
        }

        $this->goToAdherents();
    }

    public function removeAdherent(): void {
        $this->requireAdmin();

        $gateway = new UserGateway();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id !== null && $id !== false) {
            $gateway->deletePending($id);
        }

        $this->goToAdherents();
    }

    public function goToSignalements() //Maxime
    {}

    public function removeSignalement() //à voir si on la laisse ou pas //Maxime
    {}

    public function validateSignalement() //valider que le singlament a été réglé //Maxime
    {}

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

    public function updateSalle() //Houari
    {}

    public function RemoveSalle() //Victor
    {
        //$this->requireAdmin();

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

        $this->goToRoom();
    }
}