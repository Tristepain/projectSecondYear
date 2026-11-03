<?php

class User
{
    private int $id;
    private string $firstName;
    private string $lastName;
    private string $birthDate;
    // private string $birthCountry;
    // private string $birthCity;
    // private string $nationality;
    // private string $country;
    private string $city;
    private string $address;
    private int $postalCode;
    private string $phoneNumber;
    private string $mail;
    // private bool $handicap;
    // private string $gender;
    // private string $login;
    private string $passwordHash;
    private bool $isReceivingMail;
    private string $role;
    private string $status;

    public function __construct(
        int $id,
        string $firstName,
        string $lastName,
        string $birthDate,
        // string $birthCountry,
        // string $birthCity,
        // string $nationality,
        // string $country,
        string $city,
        string $address,
        int $postalCode,
        string $phoneNumber,
        string $mail,
        // bool $handicap,
        // string $gender,
        // string $login,
        string $passwordHash,
        bool $isReceivingMail,
        string $role = "Visiteur",
        string $status = "pending"
    ) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->birthDate = $birthDate;
        // $this->birthCountry = $birthCountry;
        // $this->birthCity = $birthCity;
        // $this->nationality = $nationality;
        // $this->country = $country;
        $this->city = $city;
        $this->address = $address;
        $this->postalCode = $postalCode;
        $this->phoneNumber = $phoneNumber;
        $this->mail = $mail;
        // $this->handicap = $handicap;
        // $this->gender = $gender;
        // $this->login = $login;
        $this->passwordHash = $passwordHash;
        $this->isReceivingMail = $isReceivingMail;
        $this->role = $role;
        $this->status = $status;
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

    public function getBirthDate(): string
    {
        return $this->birthDate;
    }

    // public function getBirthCountry(): string
    // {
    //     return $this->birthCountry;
    // }

    // public function getBirthCity(): string
    // {
    //     return $this->birthCity;
    // }

    // public function getNationality(): string
    // {
    //     return $this->nationality;
    // }

    // public function getCountry(): string
    // {
    //     return $this->country;
    // }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getPostalCode(): int
    {
        return $this->postalCode;
    }

    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }

    public function getMail(): string
    {
        return $this->mail;
    }

    // public function isHandicap(): bool
    // {
    //     return $this->handicap;
    // }

    // public function getGender(): string
    // {
    //     return $this->gender;
    // }

    // public function getLogin(): string
    // {
    //     return $this->login;
    // }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function isReceivingMail(): bool
    {
        return $this->isReceivingMail;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /** Un utilisateur est admin quand son rôle vaut "Administrateur" */
    public function isAdmin(): bool
    {
        return $this->role === 'Administrateur';
    }
}

?>
