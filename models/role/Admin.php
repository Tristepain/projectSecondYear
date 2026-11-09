<?php

declare(strict_types=1);

namespace models\role;

use models\dal\gateways\AccountGateway;

final class Admin
{
    public static function isAdmin(): bool
    {
        if (!isset($_SESSION['accountId'])) {
            return false;
        }

        $g = new AccountGateway();

        return $g->isAdmin((int) $_SESSION['accountId']);
    }
}

?>
