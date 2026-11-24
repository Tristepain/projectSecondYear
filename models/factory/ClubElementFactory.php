<?php

declare(strict_types=1);

namespace models\factory;

use models\objects\Data;
use models\objects\Account;
use models\objects\Inventory;
use models\objects\Purchase;
use models\objects\Room;

use ValueError;

class ClubElementFactory implements IFactory
{
     public static function create(String $type, array $params): Data
     {
        $element = NULL;

        switch ($type) {
            case "Account":
                $element = new Account($params);
                break;

            case "Inventory":
                $element = new Inventory($params);
                break;

            case "Purchase":
                $element = new Purchase($params);
                break;

            case "Room":
                $element = new Room($params);
                break;

            default:
                throw new ValueError("ClubElementFactory: wrong type");
        }

        return $element;
     }
}
