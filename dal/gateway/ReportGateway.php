<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class ReportGateway extends DefaultGateway
{
    protected string $table = 'report';
    protected string $primaryKey = 'report_id';

    public function validate(int $id): bool
    {
        $query = "UPDATE {$this->table} SET state = :state WHERE {$this->primaryKey} = :id";
        return $this->con->executeQuery($query, [
            ':state' => ['resolved', PDO::PARAM_STR],
            ':id'    => [$id, PDO::PARAM_INT]
        ]);
    }
}

?>