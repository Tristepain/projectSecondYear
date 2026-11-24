<?php

declare(strict_types=1);

namespace models\factory;

use models\objects\roomElement\RoomElement;
use models\objects\roomElement\PoolTable;
use models\objects\roomElement\Point;
use models\objects\roomElement\Schedule;
use ValueError;

class RoomElementFactory implements IFactory
{
    public static function create(String $type, array $params): RoomElement
    {
        $element= NULL;

        switch ($type)
        {
            case "PoolTable":
                $element = new PoolTable($params);
                break;

            case "Point":
                $element = new Point($params);
                break;

            case "Schedule":
                $element = new Schedule($params);
                break;

            default:
                throw new ValueError("RoomElementFactory: wrong type");
        }

        return $element;
     }
}
