<?php

declare(strict_types=1);

namespace models\dal\gateways;

use PDO;

final class ReportGateway extends Gateway
{
    /**
     * Find a report with its ID.
     *
     * @param int $id It is the ID of the report that we are looking for.
     *
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id): array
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
    public function findAll(): array
    {
        $query = "SELECT report.*,
                account.first_name AS account_first_name,
                account.last_name AS account_last_name,
                pool_table.number AS pool_table_number,
                room.name AS room_name
            FROM report
            JOIN account    ON account.account_id = report.account_id
            JOIN pool_table ON pool_table.pool_table_id = report.pool_table_id
            JOIN room       ON room.room_id = pool_table.room_id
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
    public function delete(int $id): bool
    {
        $query = "DELETE FROM report
            WHERE report_id = :id";

        return $this->co->executeQuery($query, [
            'id' => [$id, PDO::PARAM_INT]
        ]);
    }

    /**
     * Resolve a report with its ID.
     *
     * @param int $id It is the ID of the report that we want to resolve.
     *
     * @return bool If the report is resolved, we return `true`, else we return `false`.
     */
    public function resolve(int $id): bool
    {
        $query = "UPDATE report
            SET state = :state
            WHERE report_id = :id";

        return $this->co->executeQuery($query, [
            'state' => ['resolved', PDO::PARAM_STR],
            'id'    => [$id, PDO::PARAM_INT],
        ]);
    }

    /**
     * Update the state of a report
     *
     * @param int $id It is the ID of the report that we want to update.
     * @param string $state It is the new state of the report
     */
    public function updateStatus(int $id, string $status) {
        $query = "UPDATE Report
            SET state = :status,
                update_date = CURRENT_TIMESTAMP
            WHERE report_id = :id";

        $this->co->executeQuery($query, [
            'status' => [$status, \PDO::PARAM_STR],
            'id' => [$id, \PDO::PARAM_INT]
        ]);
    }
}

?>
