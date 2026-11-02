<?php

require("connection.php");
require("table.php");

class TtableGateway
{
    private Connection $con;

    public function __construct(Connection $con)
    {
        $this->con = $con;
    }

    public function insert(int $idTable, int $number, string $type, int $coX, int $coY, int $rotation) : int
    {
        $query = 'INSERT INTO Ttable(idTable, number, type, coX, coY, rotation) VALUES(:idTable, :number, :type, :coX, :coY, :rotation)';
    
        $this->con->executeQuery($query, array(
            ':idTable' => array($idTable, PDO::PARAM_INT),
            ':number' => array($number, PDO::PARAM_INT),
            ':type' => array($type, PDO::PARAM_STR),
            ':coX' => array($coX, PDO::PARAM_INT),
            ':coY' => array($coY, PDO::PARAM_INT),
            ':rotation' => array($rotation, PDO::PARAM_INT)
        ));

        return $this->con->lastInsertId();
    }

    public function update(int $idTable, int $number, string $type, int $coX, int $coY, int $rotation) : bool
    {
        $query = 'UPDATE Ttable SET number = :number, type = :type, coX = :coX, coY = :coY, rotation = :rotation WHERE idTable = :idTable';

        return $this->con->executeQuery($query, array(
            ':idTable' => array($idTable, PDO::PARAM_INT),
            ':number' => array($number, PDO::PARAM_INT),
            ':type' => array($type, PDO::PARAM_STR),
            ':coX' => array($coX, PDO::PARAM_INT),
            ':coY' => array($coY, PDO::PARAM_INT),
            ':rotation' => array($rotation, PDO::PARAM_INT)
        ));
    }

    public function delete(int $idTable) : bool
    {
        $query = 'DELETE FROM Ttable WHERE idTable = :idTable';

        return $this->con->executeQuery($query, array(
            ':idTable' => array($idTable, PDO::PARAM_INT)
        ));
    }

    public function findById(int $idTable) : array
    {
        $query = 'SELECT * FROM Ttable WHERE idTable = :idTable';

        $this->con->executeQuery($query, array(
            ':idTable' => array($idTable, PDO::PARAM_INT)
        ));

        return $this->con->getResults();
    }
}

?>