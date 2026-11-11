<?php

declare(strict_types=1);

namespace models\dal\objects;

use models\dal\objects\Data;

class Room extends Data
{
    private string $name;
    private string $street;
    private string $city;
    private string $postalCode;
    private int $clubId;
    
    public function __construct(array $params)
    {
        $this->id           = $params["id"];
        $this->name         = $params["name"];
        $this->street       = $params["street"];
        $this->city         = $params["city"];
        $this->postalCode   = $params["postalCode"];
        $this->clubId       = $params["clubId"];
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
