<?php

declare(strict_types=1);

namespace models\role;


use models\dal\gateways\AccountGateway;

final class Visitor
{
    public static function isVisitor(): bool
    {
        return !(isset($_SESSION['accountId']));
    }

    public function login(int $accountId)
    {
        $g = new AccountGateway();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        if($g->isAdmin($_SESSION['accountId'])) {
            $_SESSION['role'] = 'admin';
        }
        else {
            $_SESSION['role'] = 'user';
        }

        $_SESSION['accountId'] = $accountId;

    }
}

?>
