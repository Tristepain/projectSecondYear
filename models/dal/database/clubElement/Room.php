<?php

declare(strict_types=1);

namespace models\dal\database\clubElement;

use models\dal\database\clubElement\ClubElement;

class Room extends ClubElement
{
    private int $id;
    private string $name;
    private string $street;
    private string $city;
    private string $postalCode;
    private int $clubId;

    /*public function __construct(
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
    }*/
    
    public function __construct(
        array $params
    ) {
        $this->id           = $params["id"];
        $this->name         = $params["name"];
        $this->street       = $params["street"];
        $this->city         = $params["city"];
        $this->postalCode   = $params["postalCode"];
        $this->clubId       = $params["clubId"];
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
}
