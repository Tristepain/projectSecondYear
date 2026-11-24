<?php

declare(strict_types=1);

namespace models\dal\gateways;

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
     * Delete a general assembly with its ID.
     * 
     * @param int $id It is the ID of the element that we want to delete.
     * 
     * @return bool If the element is deleted, we return `true`, else we return `false`.
     */
    public function delete(int $id): bool
    {
        $query = "DELETE FROM general_assembly
            WHERE general_assembly_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}
