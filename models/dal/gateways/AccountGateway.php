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

    public function findAccount(string $login, string $passwordHash): Account
    {
        $query = "SELECT * FROM account
            WHERE login = :login AND passwordHash LIKE :passwordHash";
        
        $this->co->executeQuery($query,array(
            ":login"=>array($login,PDO::PARAM_STR),
            ":passwordHash"=>array($passwordHash,PDO::PARAM_STR)
        ));

        return $this->toAccount($this->co->getResults());
        
    }

    public function isAccount(string $login): bool
    {
        $query = "SELECT * FROM account
            WHERE login = :login";
        
        $this->co->executeQuery($query,array(
            ":login"=>array($login,PDO::PARAM_STR)
        ));

        return ($this->co->getResults() !== []);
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
    public function insert(
        string $firstName,
        string $lastName,
        ?DateTimeImmutable $birthDate,
        ?string $street,
        ?string $city,
        ?string $postalCode,
        ?string $phoneNumber,
        string $email,
        string $passwordHash,
        bool $isEmail = true,
        bool $isAdmin = false,
        bool $isTournament = true
    ): int {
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
            ':first_name'    => [trim($firstName), PDO::PARAM_STR],
            ':last_name'     => [trim($lastName), PDO::PARAM_STR],
            ':birth_date'    => [$birthDate?->format('Y-m-d'), $birthDate === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':street'        => [$street !== null ? trim($street) : null, $street === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':city'          => [$city !== null ? trim($city) : null, $city === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':postal_code'   => [$postalCode !== null ? trim($postalCode) : null, $postalCode === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':phone_number'  => [$phoneNumber !== null ? trim($phoneNumber) : null, $phoneNumber === null ? PDO::PARAM_NULL : PDO::PARAM_STR],
            ':email'         => [trim($email), PDO::PARAM_STR],
            ':password_hash' => [$passwordHash, PDO::PARAM_STR],
            ':is_email'      => [$isEmail, PDO::PARAM_BOOL],
            ':is_admin'      => [$isAdmin, PDO::PARAM_BOOL],
            ':is_tournament' => [$isTournament, PDO::PARAM_BOOL],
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
    public function update(
    //     int $id,
    //     string $firstName,
    //     string $lastName,
    //     ?DateTimeImmutable $birthDate,
    //     ?string $street,
    //     ?string $city,
    //     ?string $postalCode,
    //     ?string $phoneNumber,
    //     string $email,
    //     string $passwordHash,
    //     bool $isEmail = true,
    //     bool $isAdmin = false,
    //     bool $isTournament = true
        array $params): bool {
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
            ':login'         => [$params['login'], PDO::PARAM_STR],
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
        $query = "UPDATE User
                SET status = 'valid',
                    role = 'Utilisateur'
                WHERE id = :id
                    AND status = 'pending'";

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
    public function deletePending(int $id): bool
    {
        $query = "DELETE FROM User
                WHERE id = :id
                    AND status = 'pending'";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }

    /**
     * Verify if an account is an admin with its ID.
     * 
     * @param int $id It is the ID of the account that we are looking for.
     * 
     * @return array We return `true` if it is an admin, otherwise `false`.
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
        return new Account(
            /*(int) $row['id'],
            $row['firstName'],
            $row['lastName'],
            $row['birthDate'],
            $row['birthCountry'],
            $row['birthCity'],
            $row['nationality'],
            $row['country'],
            $row['city'],
            $row['address'],
            (int) $row['postalCode'],
            $row['phoneNumber'],
            $row['mail'],
            (bool) $row['handicap'],
            $row['gender'],
            $row['login'],
            $row['passwordHash'],
            (bool) $row['isReceivingMail'],
            $row['role'],
            $row['status']*/
            (int) $row['id'],
            $row['firstName'],
            $row['lastName'],
            $row['birthDate'],
            $row['birthCity'],
            $row['nationality'],
            $row['country'],
            $row['city'],
            $row['address'],
            (string) $row['postalCode'],
            $row['phoneNumber'],
            $row['mail'],
            $row['login']
            
        );
    }

    public function createAccount(string $login, string $passwordHash, string $email): bool
    {
        $query = "INSERT INTO account (login, password_hash, email) VALUES (:login, :password_hash, :email)";
        return $this->co->executeQuery($query, [
            ':login' => [$login, PDO::PARAM_STR],
            ':password_hash' => [$passwordHash, PDO::PARAM_STR],
            ':email' => [$email, PDO::PARAM_STR],
        ]);
    }
}

?>
