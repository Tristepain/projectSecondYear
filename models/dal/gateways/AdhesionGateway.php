<?php

declare(strict_types=1);

namespace models\dal\gateways;

use PDO;

final class AdhesionGateway extends Gateway
{
    /**
     * Validate the membership of an account in a club.
     *
     * @param int $accountId It is the ID of the account to validate.
     * @param int $clubId It is the ID of the club.
     *
     * @return bool If the query is executed, we return `true`, else we return `false`.
     */
    public function validate(int $accountId, int $clubId): bool
    {
        $query = "INSERT INTO adhesion (club_id, account_id, state)
            VALUES (:club_id, :account_id, 'validated')
            ON CONFLICT (club_id, account_id) DO UPDATE SET state = 'validated'";

        return $this->co->executeQuery($query, [
            ':club_id' => [$clubId, PDO::PARAM_INT],
            ':account_id' => [$accountId, PDO::PARAM_INT],
        ]);
    }
}
