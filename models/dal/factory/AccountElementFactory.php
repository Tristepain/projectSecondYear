<?php

declare(strict_types=1);

namespace models\dal\factory;

use models\dal\database\accountElement\AccountElement;
use models\dal\database\accountElement\Adhesion;
use models\dal\database\accountElement\Notification;
use models\dal\database\accountElement\Report;
use models\dal\database\clubElement\Inventory;
use models\dal\database\clubElement\Purchase;
use models\dal\database\clubElement\Room;
use models\dal\factory\IFactory;

use ValueError;

class AccountElementFactory implements IFactory
{
    public static function create(string $type, array $params) : AccountElement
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

            case ("Inventory") :
                $element = new Inventory($params);
                break;

            case ("Purchase") :
                $element = new Purchase($params);
                break;

            case ("Room") :
                $element = new Room($params);
                break;

            default:
                throw new ValueError("AccountElementFactory: wrong type");
        }

        return $element;
    }
}

?>
