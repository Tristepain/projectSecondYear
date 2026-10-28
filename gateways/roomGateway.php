<?php

require("connection.php");
require("Room.php");

class RoomGateway
{
    private Connection $con;

    public function __construct(Connection $con)
    {
        $this->con = $con;
    }

    public function insert(Room $r) : int
    {
        $query = 'INSERT INTO Room(id, name, city, street, postalCode) VALUES(:id, :name, :city, :street, :postalCode)';
    
        $this->con->executeQuery($query, array(
            ':id' => array($id, PDO::PARAM_INT),
            ':name' => array($name, PDO::PARAM_STR),
            ':city' => array($city, PDO::PARAM_STR),
            ':street' => array($street, PDO::PARAM_STR),
            ':postalCode' => array($postalCode, PDO::PARAM_INT)
        ));

        return $this->lastInsertId();
    }

    public function update(int $id, string $name, string $city, string $street, int $postalCode) : bool
    {
        $query = 'UPDATE Room SET id = :id, bame = :name, city = :city, street = :street, postalCode = :postalCode';

        return $this->con->executeQuery($query, array(
            ':id' => array($id, PDO::PARAM_INT),
            ':name' => array($name, PDO::PARAM_STR),
            ':city' => array($city, PDO::PARAM_STR),
            ':street' => array($street, PDO::PARAM_STR),
            ':postalCode' => array($id, PDO::PARAM_INT)
        ));
    }

    public function delete(int $id) : bool
    {
        $query = 'DELETE * FROM Room WHERE id = :id';

        return $this->con->executeQuery($query, array(
            ':id' => array($id, PDO::PARAM_INT)
        ));
    }

    public function findAllTables(): array {
        $query = "SELECT * FROM Table";

        $this->connection->executeQuery($query);

        return $this->connection->getResults();
    }

    public function findById(int $id) : array
    {
        $query = 'SELECT * FROM Room WHERE id = :id';

        $this->con->executeQuery($query, array(
            ':id' => array($id, PDO::PARAM_INT)
        ));

        return $this->con->getResults();
    }
}

?>