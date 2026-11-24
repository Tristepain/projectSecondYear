<?php

declare(strict_types=1);

namespace models\gateways;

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

    /**
     * Find the membership of an account in a club.
     *
     * @param int $accountId It is the ID of the account.
     * @param int $clubId It is the ID of the club.
     *
     * @return ?array We return the adhesion row, or `null` if the account isn't a member of the club.
     */
    public function findByAccount(int $accountId, int $clubId): ?array
    {
        $query = "SELECT * FROM adhesion
            WHERE account_id = :account_id
                AND club_id = :club_id";

        $this->co->executeQuery($query, [
            ':account_id' => [$accountId, PDO::PARAM_INT],
            ':club_id' => [$clubId, PDO::PARAM_INT],
        ]);

        return $this->co->getResults()[0] ?? null;
    }

    /**
     * Verify if an account is an administrator of a club.
     *
     * @param int $accountId It is the ID of the account.
     * @param int $clubId It is the ID of the club.
     *
     * @return bool We return `true` if the account has a membership in the club with the admin right, otherwise `false`.
     */
    public function isAdmin(int $accountId, int $clubId): bool
    {
        return (bool) ($this->findByAccount($accountId, $clubId)['is_admin'] ?? false);
    }

    /**
     * Verify if an account has the right to organize tournaments in a club.
     *
     * @param int $accountId It is the ID of the account.
     * @param int $clubId It is the ID of the club.
     *
     * @return bool We return `true` if the account has a membership in the club with the tournament right, otherwise `false`.
     */
    public function isTournament(int $accountId, int $clubId): bool
    {
        return (bool) ($this->findByAccount($accountId, $clubId)['is_tournament'] ?? false);
    }

    /**
     * Find all the memberships of a club.
     *
     * @param int $clubId It is the ID of the club.
     *
     * @return array We return every adhesion row of the club.
     */
    public function findAllByClub(int $clubId): array
    {
        $query = "SELECT * FROM adhesion
            WHERE club_id = :club_id";

        $this->co->executeQuery($query, [':club_id' => [$clubId, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all the administrator memberships of a club.
     *
     * @param int $clubId It is the ID of the club.
     *
     * @return array We return the adhesion rows of the club administrators. Their accounts are read
     *               with `AccountGateway`.
     */
    public function findAllAdmins(int $clubId): array
    {
        $query = "SELECT * FROM adhesion
            WHERE club_id = :club_id
                AND is_admin = TRUE
            ORDER BY account_id DESC";

        $this->co->executeQuery($query, [':club_id' => [$clubId, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }
}
