<?php

declare(strict_types=1);

namespace models\dal\factory;

use models\dal\objects\clubElement\ClubElement;
use models\dal\objects\clubElement\Account;
use models\dal\objects\clubElement\Inventory;
use models\dal\objects\clubElement\Purchase;
use models\dal\objects\clubElement\Room;
use models\dal\factory\IFactory;

use ValueError;

class ClubElementFactory implements IFactory
{
     public static function create(String $type, array $params): ClubElement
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

?>
