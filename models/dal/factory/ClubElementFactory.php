<?php

declare(strict_types=1);

namespace models\dal\factory;

use models\dal\database\clubElement\ClubElement;
use models\dal\database\clubElement\Account;
use models\dal\database\clubElement\Inventory;
use models\dal\factory\IFactory;

use ValueError;

class ClubElementFactory implements IFactory
{
     public static function create(String $type, array $params): ClubElement
     {
        $element= NULL;

        switch ($type) {
            case ("Account"):
                $event = new Account($params);
                break;

            case ("Reservation"):
                $event = new Inventory($params);
                break;

            default:
                throw new ValueError("EventFactory: wrong type");
        }

        return $event;
     }
}

?>
