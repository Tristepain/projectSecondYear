<?php

class Ttable
{
    private int $idTable;
    private int $number;
    private string $type;
    private int $coX; //coordonnées de la table sur l'axe des abscisses dans la salle
    private int $coY; //coordonnées de la table sur l'axe des ordonnées dans la salle
    private int $rotation; //désigne l'orientation de la table dans la salle

    public function __construct(int $idTable, int $number, string $type, int $coX, int $coY, int $rotation)
    {
        $this->idTable = $idTable;
        $this->number = $number;
        $this->type = $type;
        $this->coX = $coX;
        $this->coY = $coY;
        $this->rotation = $rotation;
    }

    public function getIdTable() : int
    {
        return $this->idTable;
    }

    public function getNumber() : int
    {
        return $this->number;
    }

    public function getType() : string 
    {
        return $this->type;
    }

    public function getCoX() : int 
    {
        return $this->coX;
    }

    public function getCoY() : int 
    {
        return $this->coY;
    }

    public function getRotation() : int 
    {
        return $this->rotation;
    }
}
?>