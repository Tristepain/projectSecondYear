<?php

declare(strict_types=1);

namespace models\dal\factory;

use models\dal\factory\IFactory;
use models\dal\database\roomElement\RoomElement;
use models\dal\database\roomElement\PoolTable;
use models\dal\database\roomElement\Point;
use models\dal\database\roomElement\Schedule;

use ValueError;

class RoomElementFactory implements IFactory
{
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

            case ("Schedule"):
                $element = new Schedule($params);
                break;

            default:
                throw new ValueError("RoomElementFactory: wrong type");
        }

        return $element;
     }
}

?>
