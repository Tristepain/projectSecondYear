<?php

declare(strict_types=1);

class AccountGateway
{
    /**
     * Find an account with its ID.
     * 
     * @param int $id It is the ID of the account that we are looking for.
     * 
     * @return array|false If the account is found, we return its row, else we return `false`.
     */
    public function findById(int $id): array|false
    {
        $query = "SELECT * FROM account
            WHERE account_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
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

        return $this->db->query($query)->fetchAll();
    }

    /**
     * Delete an account with its ID.
     * 
     * @param int $id It is the ID of the account that we want to delete.
     * 
     * @return bool If the account is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id): bool
    {
        $query = "DELETE FROM account
            WHERE account_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Create a new account.
     *
     * @param string $firstName First name of the account owner.
     * @param string $lastName Last name of the account owner.
     * @param string $birthDate Birth date in YYYY-MM-DD format.
     * @param string $street Street address.
     * @param string $city City.
     * @param string $postalCode Postal code.
     * @param string $phoneNumber Phone number.
     * @param string $email Email address.
     * @param string $passwordHash Hashed password.
     *
     * @return int ID of the created account.
     */
    public function create(
        string $firstName,
        string $lastName,
        string $birthDate,
        string $street,
        string $city,
        string $postalCode,
        string $phoneNumber,
        string $email,
        string $passwordHash,
    ): int {
        $sql = "INSERT INTO ACCOUNT (
                    first_name,
                    last_name,
                    birth_date,
                    street,
                    city,
                    postal_code,
                    phone_number,
                    email,
                    password_hash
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
                    :password_hash
                )
                RETURNING account_id";

        $stmt = $this->execute($sql, [
            'first_name'    => trim($firstName),
            'last_name'     => trim($lastName),
            'birth_date'    => $birthDate,
            'street'        => trim($street),
            'city'          => trim($city),
            'postal_code'   => trim($postalCode),
            'phone_number'  => trim($phoneNumber),
            'email'         => trim($email),
            'password_hash' => $passwordHash,
        ]);

        return (int) $stmt->fetchColumn();
    }
}

?>
