<?php

declare(strict_types=1);

namespace models\dal\gateways;

use PDO;

final class AdhesionGateway extends Gateway
{
    /**
     * Find an adhesion with its ID.
     * 
     * @param int $id It is the ID of the adhesion that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id): array
    {
        $query = "SELECT * FROM adhesion
            WHERE adhesion_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all adhesions.
     * 
     * @return array We return all found adhesions.
     */
    public function findAll(): array
    {
        $query = "SELECT * FROM adhesion
            ORDER BY adhesion_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete an adhesion with its ID.
     * 
     * @param int $id It is the ID of the adhesion that we want to delete.
     * 
     * @return bool If the adhesion is deleted, we return `true`, else we return `false`.
     */
    public function delete(int $id): bool
    {
        $query = "DELETE FROM adhesion
            WHERE adhesion_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    /**
     * Find the IDs of the accounts having an adhesion in the given state.
     *
     * @param string $state It is the adhesion state that we are looking for (e.g. `pending`).
     *
     * @return int[] We return the found account IDs, otherwise an empty array.
     */
    public function findAccountIdsByState(string $state): array
    {
        $query = "SELECT DISTINCT account_id FROM adhesion
            WHERE state = :state";

        $this->co->executeQuery($query, [':state' => [$state, PDO::PARAM_STR]]);

        return array_map(fn(array $row) => (int) $row['account_id'], $this->co->getResults());
    }

    /**
     * Validate the pending adhesions of an account.
     * Only adhesions whose state is `pending` are affected.
     *
     * @param int $accountId It is the ID of the account that we want to validate.
     *
     * @return bool If the query is executed, we return `true`, else we return `false`.
     */
    public function validate(int $accountId): bool
    {
        $query = "UPDATE adhesion
                SET state = 'valid'
                WHERE account_id = :accountId
                    AND state = 'pending'";

        return $this->co->executeQuery($query, [':accountId' => [$accountId, PDO::PARAM_INT]]);
    }
}

?>
