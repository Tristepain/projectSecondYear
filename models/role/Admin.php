<?php

declare(strict_types=1);

namespace models\role;


use models\dal\gateways\AccountGateway;


final class Admin
{
    public static function isAdmin()
    {

        $g = new AccountGateway();

        return $g->isAdmin($_SESSION['accountId']);

    }
}

?>
