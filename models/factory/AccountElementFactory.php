<?php

declare(strict_types=1);

namespace models\factory;

use models\objects\Data;
use models\objects\Adhesion;
use models\objects\accountElement\Notification;
use models\objects\accountElement\Report;

use ValueError;

class AccountElementFactory implements IFactory
{
    public static function create(string $type, array $params) : Data
    {
        $element = NULL;

        switch ($type)
        {
            case "Adhesion" :
                $element = new Adhesion($params);
                break;

            case "Notification" :
                $element = new Notification($params);
                break;

            case "Report" :
                $element = new Report($params);
                break;

            default:
                throw new ValueError("AccountElementFactory: wrong type");
        }

        return $element;
    }
}
