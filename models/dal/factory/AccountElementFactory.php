<?php

declare(strict_types=1);

namespace models\dal\factory;

use models\dal\objects\Data;
use models\dal\objects\Adhesion;
use models\dal\objects\accountElement\Notification;
use models\dal\objects\accountElement\Report;
use models\dal\factory\IFactory;

use ValueError;

class AccountElementFactory implements IFactory
{
    public static function create(string $type, array $params) : Data
    {
        $element = NULL;

        switch ($type)
        {
            case ("Adhesion") :
                $element = new Adhesion($params);
                break;

            case ("Notification") :
                $element = new Notification($params);
                break;

            case ("Report") :
                $element = new Report($params);
                break;

            default:
                throw new ValueError("AccountElementFactory: wrong type");
        }

        return $element;
    }
}
