<?php

declare(strict_types=1);

class ReportGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find a report with its ID.
     * 
     * @param int $id It is the ID of the report that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM report
            WHERE report_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all reports.
     * 
     * @return array We return all found reports.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM report
            ORDER BY report_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete a report with its ID.
     * 
     * @param int $id It is the ID of the report that we want to delete.
     * 
     * @return bool If the report is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM report
            WHERE report_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    /**
     * Resolve a report with its ID.
     * 
     * @param int $id It is the ID of the report that we want to resolve.
     * 
     * @return bool If the report is resolved, we return `true`, else we return `false`.
     */
    public function resolve(int $id) : bool
    {
        $query = "UPDATE report
            SET state = :state
            WHERE report_id = :id";

        return $this->co->executeQuery($query, [
            ':state' => ['resolved', PDO::PARAM_STR],
            ':id'    => [$id, PDO::PARAM_INT],
        ]);
    }
}

?>
