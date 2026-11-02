<?php

declare(strict_types=1);

class AccountGateway
{
    private Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    /**
     * Find an account with its ID.
     * 
     * @param int $id It is the ID of the account that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id) : array
    {
        $query = "SELECT * FROM account
            WHERE account_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all accounts.
     * 
     * @return array We return all found accounts.
     */
    public function findAll() : array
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
    public function deleteById(int $id) : bool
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
     * @return bool If the account is created, we return `true`, else we return `false`.
     */
    public function create(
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
    ) : bool {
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

        return $this->co->executeQuery($query, [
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
    public function updateById(
        int $id,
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
    ) : bool {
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
            ':id'            => [$id, PDO::PARAM_INT],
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
    }
}

?>
