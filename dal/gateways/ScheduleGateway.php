<?php

declare(strict_types=1);

class ScheduleGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a schedule with its ID.
     * 
     * @param int $id It is the ID of the schedule that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM schedule
            WHERE schedule_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all schedules.
     * 
     * @return array We return all found schedules.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM schedule
            ORDER BY schedule_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete a schedule with its ID.
     * 
     * @param int $id It is the ID of the schedule that we want to delete.
     * 
     * @return bool If the schedule is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM schedule
            WHERE schedule_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
