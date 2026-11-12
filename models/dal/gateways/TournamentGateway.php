<?php

declare(strict_types=1);

namespace models\dal\gateways;

use PDO;

final class TournamentGateway extends Gateway
{
    public function findById(int $id): array
    {
        $query = "SELECT * FROM tournament WHERE tournament_id = :id";
        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
        return $this->co->getResults();
    }

    public function findAll(): array
    {
        $query = "SELECT * FROM tournament ORDER BY start_date DESC";
        $this->co->executeQuery($query);
        return $this->co->getResults();
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM tournament WHERE tournament_id = :id";
        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    public function insert(string $name, string $format, string $startDate, int $duration): int
    {
        $query = "INSERT INTO tournament (name, format, start_date, duration, status) 
                  VALUES (:name, :format, :start_date, :duration, 'registration')";
        
        $this->co->executeQuery($query, [
            ':name' => [$name, PDO::PARAM_STR],
            ':format' => [$format, PDO::PARAM_STR],
            ':start_date' => [$startDate, PDO::PARAM_STR],
            ':duration' => [$duration, PDO::PARAM_INT],
        ]);

        return (int) $this->co->lastInsertId();
    }
}
?>