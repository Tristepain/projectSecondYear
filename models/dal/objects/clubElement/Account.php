<?php

declare(strict_types=1);

namespace models\dal\objects\clubElement;

use models\dal\objects\clubElement\ClubElement;

use DateTimeImmutable;

class Account extends ClubElement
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
    
    public function __construct(array $params)
    {
        $this->id           = $params["id"];
        $this->firstName    = $params["firstName"];
        $this->lastName     = $params["lastName"];
        $this->birthDate    = $params["birthDate"];
        $this->street       = $params["street"];
        $this->city         = $params["city"];
        $this->postalCode   = $params["postalCode"];
        $this->phoneNumber  = $params["phoneNumber"];
        $this->email        = $params["email"];
        $this->passwordHash = $params["passwordHash"];
        $this->isEmail      = $params["isEmail"];
        $this->isAdmin      = $params["isAdmin"];
        $this->isTournament = $params["isTournament"];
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
}

?>
