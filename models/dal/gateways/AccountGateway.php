<?php

declare(strict_types=1);

namespace models\dal\gateways;

use PDO;
use DateTimeImmutable;

const EMAIL = ':email';

final class AccountGateway extends Gateway
{
    /**
     * Find an account with its ID.
     *
     * @param int $id It is the ID of the account that we are looking for.
     *
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id): array
    {
        $query = "SELECT * FROM account
            WHERE account_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find an account with its email address.
     *
     * @param string $email It is the email address of the account that we are looking for.
     *
     * @return array We return the found row, otherwise an empty array.
     */
    public function findByEmail(string $email): array
    {
        $query = "SELECT * FROM account
            WHERE email = :email";

        $this->co->executeQuery($query, [EMAIL => [trim($email), PDO::PARAM_STR]]);

        return $this->co->getResults();
    }

    /**
     * Find the data needed to authenticate an account with its email address.
     *
     * @param string $email It is the email address typed in the login form.
     * @param int $clubId It is the club whose membership state is read.
     *
     * @return ?array The `account_id`, `password_hash`, `is_admin` and `membership_state` of the account,
     *                or `null` if no account uses this email address.
     */
    public function findCredentialsByEmail(string $email, int $clubId): ?array
    {
        $query = "SELECT a.account_id, a.password_hash, a.is_admin, ad.state AS membership_state
            FROM account a
            LEFT JOIN adhesion ad ON ad.account_id = a.account_id AND ad.club_id = :club_id
            WHERE a.email = :email";

        $this->co->executeQuery($query, [
            EMAIL => [trim($email), PDO::PARAM_STR],
            ':club_id' => [$clubId, PDO::PARAM_INT],
        ]);

        return $this->co->getResults()[0] ?? null;
    }

    /**
     * Find all accounts with their membership state in a club.
     *
     * @param int $clubId It is the club whose membership state is read.
     *
     * @return array Every account row, with an extra `membership_state` column
     *               (`null` when the account has no membership row for the club).
     */
    public function findAllWithMembership(int $clubId): array
    {
        $query = "SELECT a.*, ad.state AS membership_state
            FROM account a
            LEFT JOIN adhesion ad ON ad.account_id = a.account_id AND ad.club_id = :club_id
            ORDER BY a.account_id DESC";

        $this->co->executeQuery($query, [':club_id' => [$clubId, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    public function isAccount(string $email): bool
    {
        $query = "SELECT * FROM account
            WHERE email = :email";

        $this->co->executeQuery($query, [
            ":email"=>array($email,PDO::PARAM_STR)
        ]);

        return $this->co->getResults() !== [];
    }

    /**
     * Find all admin accounts.
     *
     * @return array We return all found admin accounts.
     */
    public function findAllAdmin(): array
    {
        $query = "SELECT * FROM account
            WHERE is_admin = true
            ORDER BY account_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete an account with its ID.
     *
     * @param int $id It is the ID of the account that we want to delete.
     *
     * @return bool If the account is deleted, we return `true`, else we return `false`.
     */
    public function delete(int $id): bool
    {
        $query = "DELETE FROM account
            WHERE account_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    /**
     * Create a new account.
     *
     * @param string $firstName First name of the account owner.
     * @param string $lastName Last name of the account owner.
     * @param ?DateTimeImmutable $birthDate Birth date in YYYY-MM-DD format.
     * @param ?string $street Street address.
     * @param ?string $city City.
     * @param ?string $postalCode Postal code.
     * @param ?string $phoneNumber Phone number.
     * @param string $email Email address.
     * @param string $passwordHash Hashed password.
     * @param bool $isEmail Whether the account has email enabled.
     * @param bool $isAdmin Whether the account is an administrator.
     * @param bool $isTournament Whether the account has tournament access.
     *
     * @return int The ID of the created account.
     */
    public function insert(array $params): int
    {
        $query = "INSERT INTO account (
                    first_name,
                    last_name,
                    birth_date,
                    street,
                    city,
                    postal_code,
                    phone_number,
                    email,
                    password_hash,
                    is_email,
                    is_admin,
                    is_tournament
                )
                VALUES (
                    :first_name,
                    :last_name,
                    :birth_date,
                    :street,
                    :city,
                    :postal_code,
                    :phone_number,
                    :email,
                    :password_hash,
                    :is_email,
                    :is_admin,
                    :is_tournament
                )";

        $this->co->executeQuery($query, [
            ':first_name'    => [trim($params['first_name']), PDO::PARAM_STR],
            ':last_name'     => [trim($params['last_name']), PDO::PARAM_STR],
            ':birth_date'    => [$params['birth_date']?->format('Y-m-d'), $params['birth_date'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':street'        => [$params['street'] !== null ? trim($params['street']) : null, $params['street'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':city'          => [$params['city'] !== null ? trim($params['city']) : null, $params['city'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':postal_code'   => [$params['postal_code'] !== null ? trim($params['postal_code']) : null, $params['postal_code'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':phone_number'  => [$params['phone_number'] !== null ? trim($params['phone_number']) : null, $params['phone_number'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            EMAIL         => [trim($params['email']), PDO::PARAM_STR],
            ':password_hash' => [$params['password_hash'], PDO::PARAM_STR],
            ':is_email'      => [$params['is_email'], PDO::PARAM_BOOL],
            ':is_admin'      => [$params['is_admin'], PDO::PARAM_BOOL],
            ':is_tournament' => [$params['is_tournament'], PDO::PARAM_BOOL],
        ]);

        return (int) $this->co->lastInsertId();
    }

    /**
     * Update an account with its ID.
     *
     * @param int $id It is the ID of the account that we want to update.
     * @param string $firstName New first name of the account owner.
     * @param string $lastName New last name of the account owner.
     * @param ?DateTimeImmutable $birthDate New birth date.
     * @param ?string $street New street address.
     * @param ?string $city New city.
     * @param ?string $postalCode New postal code.
     * @param ?string $phoneNumber New phone number.
     * @param string $email New email address.
     * @param string $passwordHash New hashed password.
     * @param bool $isEmail Whether the account has email enabled.
     * @param bool $isAdmin Whether the account is an administrator.
     * @param bool $isTournament Whether the account has tournament access.
     *
     * @return bool If the account is updated, we return `true`, else we return `false`.
     */
    public function update(array $params): bool
    {
        $query = "UPDATE account
                SET first_name = :first_name,
                    last_name = :last_name,
                    birth_date = :birth_date,
                    street = :street,
                    city = :city,
                    postal_code = :postal_code,
                    phone_number = :phone_number,
                    email = :email,
                    password_hash = :password_hash,
                    is_email = :is_email,
                    is_admin = :is_admin,
                    is_tournament = :is_tournament
                WHERE account_id = :id";

        return $this->co->executeQuery($query, [
            ':id'            => [$params['id'], PDO::PARAM_INT],
            ':first_name'    => [trim($params['first_name']), PDO::PARAM_STR],
            ':last_name'     => [trim($params['last_name']), PDO::PARAM_STR],
            ':birth_date'    => [$params['birth_date']?->format('Y-m-d'), $params['birth_date'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':street'        => [$params['street'] !== null ? trim($params['street']) : null, $params['street'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':city'          => [$params['city'] !== null ? trim($params['city']) : null, $params['city'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':postal_code'   => [$params['postal_code'] !== null ? trim($params['postal_code']) : null, $params['postal_code'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':phone_number'  => [$params['phone_number'] !== null ? trim($params['phone_number']) : null, $params['phone_number'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            EMAIL         => [trim($params['email']), PDO::PARAM_STR],
            ':password_hash' => [$params['password_hash'], PDO::PARAM_STR],
            ':is_email'      => [$params['is_email'], PDO::PARAM_BOOL],
            ':is_admin'      => [$params['is_admin'], PDO::PARAM_BOOL],
            ':is_tournament' => [$params['is_tournament'], PDO::PARAM_BOOL],
        ]);
    }

    /**
     * Delete an account with its ID.
     *
     * @param int $id It is the ID of the account that we want to delete.
     *
     * @return bool If the query is executed, we return `true`, else we return `false`.
     */
    public function deleteAccount(int $id): bool
    {
        $query = "DELETE FROM account
                WHERE account_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    /**
     * Verify if an account is an admin with its ID.
     *
     * @param int $id It is the ID of the account that we are looking for.
     *
     * @return bool We return `true` if it is an admin, otherwise `false`.
     */
    public function isAdmin(int $id): bool
    {
        $query = "SELECT is_admin FROM account
            WHERE account_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        $results = $this->co->getResults();

        return (bool) ($results[0]['is_admin'] ?? false);
    }
}
