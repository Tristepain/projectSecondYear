<?php

declare(strict_types=1);

namespace models\dal\objects;

class Account
{
    private int $id;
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

    public function __construct(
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
    ) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->birthDate = $birthDate;
        $this->street = $street;
        $this->city = $city;
        $this->postalCode = $postalCode;
        $this->phoneNumber = $phoneNumber;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->isEmail = $isEmail;
        $this->isAdmin = $isAdmin;
        $this->isTournament = $isTournament;
    }

    public function getId(): int
    {
        return $this->id;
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

    public function setId(int $id)
    {
        $this->id = $id;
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
