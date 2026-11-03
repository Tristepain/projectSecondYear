<?php

namespace gateways;

class InventoryGateway extends IGateway {
    public function __construct() {
        parent::__construct();
    }

    public function findAllItems(): array {
        $query = "SELECT * FROM Stock";

        $this->connection->executeQuery($query);

        return $this->connection->getResults();
    }

    public function insertItem(string $name, string $category, int $remaining_quantity, int $minimum_quantity): void {
        $query = "INSERT INTO Stock VALUES (NULL, :name, :category, :remaining_quantity, :minimum_quantity, 1)";

        $this->connection->executeQuery($query, [
            "name" => [$name, \PDO::PARAM_STR],
            "category" => [$category, \PDO::PARAM_STR],
            "remaining_quantity" => [$remaining_quantity, \PDO::PARAM_INT],
            "minimum_quantity" => [$minimum_quantity, \PDO::PARAM_INT]
        ]);
    }

    public function updateItem(int $id, string $name, string $category, int $remaining_quantity, int $minimum_quantity): void {
        $query = "UPDATE Stock SET name = :name, category = :category, remaining_quantity = :remaining_quantity, minimum_quantity = :minimum_quantity WHERE stock_id = :id";

        $this->connection->executeQuery($query, [
            "id" => [$id, \PDO::PARAM_INT],
            "name" => [$name, \PDO::PARAM_STR],
            "category" => [$category, \PDO::PARAM_STR],
            "remaining_quantity" => [$remaining_quantity, \PDO::PARAM_INT],
            "minimum_quantity" => [$minimum_quantity, \PDO::PARAM_INT]
        ]);
    }

    public function deleteItem(int $id): void {
        $query = "DELETE FROM Stock WHERE stock_id = :id";

        $this->connection->executeQuery($query, [
            "id" => [$id, \PDO::PARAM_INT]
        ]);
    }
}
