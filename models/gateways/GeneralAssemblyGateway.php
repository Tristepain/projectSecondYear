<?php

declare(strict_types=1);

namespace models\gateways;

use PDO;

final class GeneralAssemblyGateway extends Gateway
{
    /**
     * Find all general assemblies.
     * 
     * @return array We return all found general assemblies.
     */
    public function findAll(): array
    {
        $query = "SELECT * FROM general_assembly
            ORDER BY general_assembly_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Find the general assemblies that have not started yet.
     *
     * @return array We return the upcoming general assemblies, each with its `room_id`, the soonest first.
     */
    public function findUpcoming(): array
    {
        $query = "SELECT * FROM general_assembly
            WHERE start_date > NOW()
            ORDER BY start_date ASC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM general_assembly
            WHERE general_assembly_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}
