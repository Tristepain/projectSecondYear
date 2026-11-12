<?php

declare(strict_types=1);

namespace models\dal\factory;

use models\dal\objects\event\Reservation;
use models\dal\objects\event\GeneralAssembly;
use models\dal\objects\event\Tournament;
use models\dal\factory\IFactory;
use models\dal\objects\event\Event;

use ValueError;

class EventFactory implements IFactory
{
     public static function create(String $type, array $params): Event
     {
        $event= NULL;

        switch ($type) {
            case ("GeneralAssembly"):
                $event = new GeneralAssembly($params);
                break;

            case ("Reservation"):
                $event = new Reservation($params);
                break;

            case ("Tournament"):
                $event = new Tournament($params);
                break;    

            default:
                throw new ValueError("EventFactory: wrong type");
        }

        return $event;
     }
}

?>
