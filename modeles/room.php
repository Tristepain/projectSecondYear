<?php

class Room 
{
    private int $id;
    private string $name;
    private string $city;
    private string $street;
    private int $postalCode;

    public function __construct(int $id, string $name, string $city, string $street, int $postalCode)
    {
        $this->id = $id;
        $this->name = $name;
        $this->city = $city;
        $this->street = $street;
        $this->postalCode = $postalCode;
    }

    public function getId() : int
    {
        return $this->id;
    }

    public function getName() : string
    {
        return $this->name;
    }

    public function getCity() : string
    {
        return $this->city;
    }

    public function getStreet() : string
    {
        return $this->street;
    }

    public function getPostalCode() : int
    {
        return $this->postalCode;
    }
}

?>