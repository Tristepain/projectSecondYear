<?php

namespace controllers;

use gateways\InventoryGateway;

class AdminController {
    public function __construct() {}

    public function goToInventory(): void {
        global $twig;

        $gateway = new InventoryGateway();

        $inventory = $gateway->findAllItems();

        echo $twig->render('inventory.html.twig', [
            "inventory" => $inventory
        ]);
    }

    public function addItems(): void {
        global $twig;

        $gateway = new InventoryGateway();

        $name = $_POST['name'];
        $category = $_POST['category'];
        $remaining_quantity = $_POST['remaining_quantity'];
        $minimum_quantity = $_POST['minimum_quantity'];

        $gateway->insertItem($name, $category, $remaining_quantity, $minimum_quantity);

        $inventory = $gateway->findAllItems();

        echo $twig->render('inventory.html.twig', [
            "inventory" => $inventory
        ]);
    }

    public function deleteItem(): void {
        global $twig;

        $gateway = new InventoryGateway();

        $id = $_GET['id'];

        $gateway->deleteItem($id);

        $this->goToInventory();
    }
}
