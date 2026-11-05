<?php

declare(strict_types=1);

namespace models\role;

final class Visitor
{
    public static function isVisitor(): bool
    {
        return !(isset($_SESSION['accountId']));
    }

    public function login(int $accountId)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION['accountId'] = $accountId;
    }
}

?>
