<?php

declare(strict_types=1);

namespace models\dal\objects;

use models\dal\objects\Data;

use DateTimeImmutable;

class Account extends Data
{
    private string $firstName;
    private string $lastName;
    private ?DateTimeImmutable $birthDate;
    private ?string $street;
    private ?string $city;
    private ?string $postalCode;
    private ?string $phoneNumber;
    private string $email;
    private string $passwordHash;
    private bool $isEmail;
    private bool $isAdmin;
    private bool $isTournament;

    public function __construct(array $params)
    {
        $this->id           = $params["account_id"];
        $this->firstName    = $params["first_name"];
        $this->lastName     = $params["last_name"];
        $this->birthDate    = $params["birth_date"];
        $this->street       = $params["street"];
        $this->city         = $params["city"];
        $this->postalCode   = $params["postal_code"];
        $this->phoneNumber  = $params["phone_number"];
        $this->email        = $params["email"];
        $this->passwordHash = $params["password_hash"];
        $this->isEmail      = $params["is_email"];
        $this->isAdmin      = $params["is_admin"];
        $this->isTournament = $params["is_tournament"];
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getBirthDate(): ?DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function isEmail(): bool
    {
        return $this->isEmail;
    }

    public function isAdmin(): bool
    {
        return $this->isAdmin;
    }

    public function isTournament(): bool
    {
        return $this->isTournament;
    }

    public function setFirstName(string $firstName)
    {
        $this->firstName = $firstName;
    }

    public function setLastName(string $lastName)
    {
        $this->lastName = $lastName;
    }

    public function setBirthDate(?DateTimeImmutable $birthDate)
    {
        $this->birthDate = $birthDate;
    }

    public function setStreet(?string $street)
    {
        $this->street = $street;
    }

    public function setCity(?string $city)
    {
        $this->city = $city;
    }

    public function setPostalCode(?string $postalCode)
    {
        $this->postalCode = $postalCode;
    }

    public function setPhoneNumber(?string $phoneNumber)
    {
        $this->phoneNumber = $phoneNumber;
    }

    public function setEmail(string $email)
    {
        $this->email = $email;
    }

    public function setPasswordHash(string $passwordHash)
    {
        $this->passwordHash = $passwordHash;
    }

    public function setIsEmail(bool $isEmail)
    {
        $this->isEmail = $isEmail;
    }

    public function setIsAdmin(bool $isAdmin)
    {
        $this->isAdmin = $isAdmin;
    }

    public function setIsTournament(bool $isTournament)
    {
        $this->isTournament = $isTournament;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'birthDate' => $this->birthDate,
            'street' => $this->street,
            'city' => $this->city,
            'postalCode' => $this->postalCode,
            'phoneNumber' => $this->phoneNumber,
            'email' => $this->email,
            'passwordHash' => $this->passwordHash,
            'isEmail' => $this->isEmail,
            'isAdmin' => $this->isAdmin,
            'isTournament' => $this->isTournament,
        ];
    }
}

?>
