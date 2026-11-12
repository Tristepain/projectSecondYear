<?php

declare(strict_types=1);

namespace models\dal\objects\clubElement;

use models\dal\objects\clubElement\ClubElement;

class Room extends ClubElement
{
    private int $id;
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

?>
