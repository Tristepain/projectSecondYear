<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class AccountGateway extends DefaultGateway
{
    protected string $table = 'account';
    protected string $primaryKey = 'account_id';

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

        $result = (int) $stmt->fetchColumn();

        return $result;
    }
}

?>
