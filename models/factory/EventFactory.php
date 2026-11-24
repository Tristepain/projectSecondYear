<?php

declare(strict_types=1);

namespace models\factory;

use models\objects\event\Reservation;
use models\objects\event\GeneralAssembly;
use models\objects\event\Event;

use ValueError;

class EventFactory implements IFactory
{
     public static function create(String $type, array $params): Event
     {
        $event= NULL;

        switch ($type) {
            case "GeneralAssembly":
                $event = new GeneralAssembly($params);
                break;

            case "Reservation":
                $event = new Reservation($params);
                break;

            default:
                throw new ValueError("EventFactory: wrong type");
        }

        return $event;
     }
}
