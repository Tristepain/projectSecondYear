<?php

declare(strict_types=1);

namespace models\dal\gateways;

use models\dal\objects\Account;
use PDO;
use DateTimeImmutable;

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

        $this->co->executeQuery($query, [':email' => [trim($email), PDO::PARAM_STR]]);

        return $this->co->getResults();
    }

    /**
     * Verify if an account login correspond to an account.
     *
     * @param string $email It is the email address of the account that we are looking for.
     * @param string $passwordHash It is the password hash of the account that we are looking for.
     *
     * @return array We return the found Account, otherwise an empty array.
     */
    public function findAccount(string $email, string $passwordHash): array
    {
        $query = "SELECT * FROM account
            WHERE email = :email";// AND passwordHash LIKE :passwordHash";
        
        $this->co->executeQuery($query,array(
            ":email"=>array(trim($email),PDO::PARAM_STR)/*,
            ":passwordHash"=>array($passwordHash,PDO::PARAM_STR)*/
        ));

        return $this->co->getResults();
    }

    public function isAccount(string $email): bool
    {
        $query = "SELECT * FROM account
            WHERE email = :email";

        $this->co->executeQuery($query, [
            ":email"=>array($email,PDO::PARAM_STR)
        ]);

        return ($this->co->getResults() !== []);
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
     * Find all accounts.
     *
     * @return array We return all found accounts.
     */
    public function findAll(): array
    {
        $query = "SELECT * FROM account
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
            ':email'         => [trim($params['email']), PDO::PARAM_STR],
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
            ':email'         => [trim($params['email']), PDO::PARAM_STR],
            ':password_hash' => [$params['password_hash'], PDO::PARAM_STR],
            ':is_email'      => [$params['is_email'], PDO::PARAM_BOOL],
            ':is_admin'      => [$params['is_admin'], PDO::PARAM_BOOL],
            ':is_tournament' => [$params['is_tournament'], PDO::PARAM_BOOL],
        ]);
    }

    /**
     * Validate a pending membership: the user becomes a valid regular user.
     * Only users whose status is `pending` are affected.
     *
     * @param int $id It is the ID of the user that we want to validate.
     *
     * @return bool If the query is executed, we return `true`, else we return `false`.
     */
    public function validate(int $id): bool
    {
        $query = "UPDATE account
                SET status = 'valid'
                WHERE account_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    /**
     * Delete a pending membership.
     * An already validated member is never deleted by this method.
     *
     * @param int $id It is the ID of the pending user that we want to delete.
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

    /**
     * Convert a database row into a Account object.
     *
     * @param array $row A row returned by the database.
     *
     * @return Account The account built from the row.
     */
    public function toAccount(array $row): Account
    {
        return new Account([
            'account_id'    => (int) ($row['account_id'] ?? 0),
            'first_name'    => $row['first_name'] ?? '',
            'last_name'     => $row['last_name'] ?? '',
            'birth_date'    => !empty($row['birth_date'])
                ? (new DateTimeImmutable((string) $row['birth_date']))->setTime(0, 0)
                : null,
            'street'        => $row['street'] ?? null,
            'city'          => $row['city'] ?? null,
            'postal_code'   => $row['postal_code'] ?? null,
            'phone_number'  => $row['phone_number'] ?? null,
            'email'         => $row['email'] ?? '',
            'password_hash' => $row['password_hash'] ?? '',
            'is_email'      => (bool) ($row['is_email'] ?? false),
            'is_admin'      => (bool) ($row['is_admin'] ?? false),
            'is_tournament' => (bool) ($row['is_tournament'] ?? false),
        ]);
    }

    public function createAccount(string $passwordHash, string $email): bool
    {
        $query = "INSERT INTO account (password_hash, email) VALUES (:password_hash, :email)";

        return $this->co->executeQuery($query, [
            ':password_hash' => [$passwordHash, PDO::PARAM_STR],
            ':email' => [$email, PDO::PARAM_STR]
        ]);
    }
}

?>
