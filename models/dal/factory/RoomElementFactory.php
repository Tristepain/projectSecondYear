<?php


namespace Models\Dal\Factory;

use models\dal\factory\IFactory;
use models\Dal\Database\roomElement\RoomElement;
use models\Dal\Database\roomElement\PoolTable;
use models\Dal\Database\roomElement\Point;

use ValueError;

class RoomElementFactory implements IFactory{
    public static function create(String $type, array $params): RoomElement
     {
        $element= NULL;
        switch ($type)
        {
            case ("PoolTable"):
                $element = new PoolTable($params);
                break;
            case ("Point"):
                $element = new Point($params);
                break;
            default:
                throw new ValueError("RoomElementFactory : Mauvais type");
        }
        return $element;

     }
}

?>