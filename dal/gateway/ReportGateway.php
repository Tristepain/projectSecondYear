<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class ReportGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a report with its ID.
     * 
     * @param int $id It is the ID of the report that we are looking for.
     * 
     * @return array|false If the report is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM report
            WHERE report_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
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

        return $this->db->query($query)->fetchAll();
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

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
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

        $stmt = $this->db->prepare($query);
        $stmt->execute($query, [
            ':state' => ['resolved', PDO::PARAM_STR],
            ':id'    => [$id, PDO::PARAM_INT]
        ]);

        return $stmt->rowCount() > 0;
    }
}

?>
