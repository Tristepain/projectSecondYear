<?php

declare(strict_types=1);

class ReservationGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a reservation with its ID.
     * 
     * @param int $id It is the ID of the reservation that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM reservation
            WHERE reservation_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all reservations.
     * 
     * @return array We return all found reservations.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM reservation
            ORDER BY reservation_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete a reservation with its ID.
     * 
     * @param int $id It is the ID of the reservation that we want to delete.
     * 
     * @return bool If the reservation is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM reservation
            WHERE reservation_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
