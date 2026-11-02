<?php

namespace gateways;

use Room;

class RoomGateway extends IGateway {
    public function __construct() {
        parent::__construct();
    }

    public function insert(Room $r): bool {
        $query = 'INSERT INTO Room(name, city, street, postalCode) VALUES(:name, :city, :street, :postalCode)';
        return $this->connection->executeQuery($query, [
            ':name' => [$r->getName(), \PDO::PARAM_STR],
            ':city' => [$r->getCity(), \PDO::PARAM_STR],
            ':street' => [$r->getStreet(), \PDO::PARAM_STR],
            ':postalCode' => [$r->getPostalCode(), \PDO::PARAM_INT]
        ]);
    }

    public function update(int $id, string $name, string $city, string $street, int $postalCode): bool {
        $query = 'UPDATE Room SET name = :name, city = :city, street = :street, postalCode = :postalCode WHERE id = :id';
        return $this->connection->executeQuery($query, [
            ':id' => [$id, \PDO::PARAM_INT],
            ':name' => [$name, \PDO::PARAM_STR],
            ':city' => [$city, \PDO::PARAM_STR],
            ':street' => [$street, \PDO::PARAM_STR],
            ':postalCode' => [$postalCode, \PDO::PARAM_INT]
        ]);
    }

    public function delete(int $id): bool {
        $query = 'DELETE FROM Room WHERE id = :id';
        return $this->connection->executeQuery($query, [
            ':id' => [$id, \PDO::PARAM_INT]
        ]);
    }

    public function findAllRooms(): array {
        $query = 'SELECT * FROM Room';
        $this->connection->executeQuery($query);
        return $this->connection->getResults();
    }

    public function findById(int $id): array {
        $query = 'SELECT * FROM Room WHERE id = :id';
        $this->connection->executeQuery($query, [
            ':id' => [$id, \PDO::PARAM_INT]
        ]);
        return $this->connection->getResults();
    }
}