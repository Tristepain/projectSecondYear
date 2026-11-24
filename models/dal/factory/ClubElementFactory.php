<?php

declare(strict_types=1);

namespace models\dal\factory;

use models\dal\objects\Data;
use models\dal\objects\Account;
use models\dal\objects\Inventory;
use models\dal\objects\Purchase;
use models\dal\objects\Room;
use models\dal\factory\IFactory;

use ValueError;

class ClubElementFactory implements IFactory
{
     public static function create(String $type, array $params): Data
     {
        $element = NULL;

        switch ($type) {
            case ("Account"):
                $element = new Account($params);
                break;

            case ("Inventory"):
                $element = new Inventory($params);
                break;

            case ("Purchase"):
                $element = new Purchase($params);
                break;

            case ("Room"):
                $element = new Room($params);
                break;

            default:
                throw new ValueError("ClubElementFactory: wrong type");
        }

        return $element;
     }
}
