<?php

namespace gateways;

class ReportGateway extends IGateway {
    public function __construct() {
        parent::__construct();
    }

    public function findAllReports(): array {
        $query = "SELECT * FROM Report";

        $this->connection->executeQuery($query);

        return $this->connection->getResults();
    }

    public function updateReportState(int $id, string $state) {
        $query = "UPDATE Report SET state = :state WHERE report_id = :id";

        $this->connection->executeQuery($query, [
            'id' => [$id, \PDO::PARAM_INT],
            'state' => [$state, \PDO::PARAM_STR]
        ]);
    }

    public function removeReport(int $id): void {
        $query = "DELETE FROM Report WHERE report_id = :id";

        $this->connection->executeQuery($query);
    }

    public function validateReport(int $id): void {
        $query = "UPDATE Report SET state = ";

        $this->connection->executeQuery($query);
    }
}
