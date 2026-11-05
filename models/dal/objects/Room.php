<?php

declare(strict_types=1);

namespace models\dal\objects;

class Room
{
    private int $id;
    private string $name;
    private string $street;
    private string $city;
    private string $postalCode;
    private int $clubId;

    public function __construct(
        int $id,
        string $name,
        string $street,
        string $city,
        string $postalCode,
        int $clubId
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->street = $street;
        $this->city = $city;
        $this->postalCode = $postalCode;
        $this->clubId = $clubId;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function getClubId(): int
    {
        return $this->clubId;
    }

    public function setId(int $id)
    {
        $this->id = $id;
    }

    public function setName(string $name)
    {
        $this->name = $name;
    }

    public function setStreet(string $street)
    {
        $this->street = $street;
    }

    public function setCity(string $city)
    {
        $this->city = $city;
    }

    public function setPostalCode(string $postalCode)
    {
        $this->postalCode = $postalCode;
    }

    public function setClubId(int $clubId)
    {
        $this->clubId = $clubId;
    }
}

?>
